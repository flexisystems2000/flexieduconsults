<?php
declare(strict_types=1);

/**
 * Flexi OAuth 2.0 / PKCE server helpers.
 * Requires FIREBASE_SERVICE_ACCOUNT_JSON and FLEXI_OAUTH_ADMIN_EMAILS
 * (or FLEXI_OAUTH_ADMIN_UIDS) in the PHP host environment.
 */
const FLEXI_OAUTH_PROJECT = 'waec2026jamb2027';
const FLEXI_OAUTH_API_KEY = 'AIzaSyA0bM6pk1T1peGSS7quvFPEMOMuplnNRNM';
const FLEXI_OAUTH_SCOPES = ['profile:read', 'results:read', 'attempts:read'];

/** Restrict browser calls from the separately hosted F.E.CAdminpanel. Set a comma-separated exact origin allowlist on the PHP host. */
function fo_cors(): void {
    $origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    $configuredOrigins = getenv('FLEXI_OAUTH_ALLOWED_ORIGINS');
    // The static F.E.CAdminpanel is served from this exact GitHub Pages origin.
    // Hosts may override the default with a comma-separated allowlist.
    $allowed = array_filter(array_map('trim', explode(',', $configuredOrigins !== false && $configuredOrigins !== '' ? $configuredOrigins : 'https://flexisystems2000.github.io')));
    if ($origin !== '' && in_array($origin, $allowed, true)) {
        header('Access-Control-Allow-Origin: '.$origin);
        header('Vary: Origin');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Authorization, Content-Type');
        header('Access-Control-Max-Age: 600');
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        if ($origin === '' || !in_array($origin, $allowed, true)) {
            http_response_code(403);
            exit;
        }
        http_response_code(204);
        exit;
    }
}
fo_cors();

function fo_json(array $data, int $status=200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function fo_b64u(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function fo_random(int $bytes=32): string { return fo_b64u(random_bytes($bytes)); }
function fo_body(): array {
    $raw=file_get_contents('php://input') ?: '';
    $j=json_decode($raw,true);
    return is_array($j) ? $j : $_POST;
}
function fo_bearer(): string {
    $h=$_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!$h && function_exists('getallheaders')) { $a=getallheaders(); $h=$a['Authorization'] ?? $a['authorization'] ?? ''; }
    return preg_match('/^Bearer\s+(.+)$/i',trim($h),$m) ? trim($m[1]) : '';
}
function fo_http(string $method,string $url,array $headers=[],?string $body=null): array {
    $ctx=stream_context_create(['http'=>['method'=>$method,'header'=>implode("\r\n",$headers),'content'=>$body ?? '', 'timeout'=>20,'ignore_errors'=>true]]);
    $raw=@file_get_contents($url,false,$ctx);
    $line=$http_response_header[0] ?? '';
    preg_match('/\s(\d{3})\s/',$line,$m);
    $status=(int)($m[1] ?? 0);
    $data=is_string($raw) ? json_decode($raw,true) : null;
    if ($status<200 || $status>=300 || !is_array($data)) throw new RuntimeException('Secure upstream request failed (HTTP '.$status.').');
    return $data;
}
function fo_service_account(): array {
    $raw=getenv('FIREBASE_SERVICE_ACCOUNT_JSON') ?: '';
    $sa=json_decode($raw,true);
    if (!is_array($sa) || empty($sa['client_email']) || empty($sa['private_key'])) throw new RuntimeException('FIREBASE_SERVICE_ACCOUNT_JSON is not configured on the PHP host.');
    return $sa;
}
function fo_google_access_token(): string {
    static $cached=null;
    if ($cached) return $cached;
    $sa=fo_service_account();
    $now=time();
    $head=fo_b64u(json_encode(['alg'=>'RS256','typ'=>'JWT']));
    $claims=fo_b64u(json_encode(['iss'=>$sa['client_email'],'scope'=>'https://www.googleapis.com/auth/datastore','aud'=>'https://oauth2.googleapis.com/token','iat'=>$now,'exp'=>$now+3500]));
    $input=$head.'.'.$claims;
    if (!openssl_sign($input,$sig,$sa['private_key'],OPENSSL_ALGO_SHA256)) throw new RuntimeException('Could not sign Google service assertion.');
    $token=fo_http('POST','https://oauth2.googleapis.com/token',['Content-Type: application/x-www-form-urlencoded'],http_build_query(['grant_type'=>'urn:ietf:params:oauth:grant-type:jwt-bearer','assertion'=>$input.'.'.fo_b64u($sig)]));
    return $cached=(string)$token['access_token'];
}
function fo_firestore_url(string $path): string {
    $base='https://firestore.googleapis.com/v1/projects/'.FLEXI_OAUTH_PROJECT.'/databases/(default)/documents';
    $path=ltrim($path,'/');
    // Firestore collection/document paths use a slash, but RPC-style document
    // methods such as :runQuery are appended directly to /documents.
    return $path!=='' && $path[0]===':' ? $base.$path : $base.'/'.$path;
}
function fo_fs_value(mixed $v): array {
    if (is_string($v)) return ['stringValue'=>$v];
    if (is_int($v)) return ['integerValue'=>(string)$v];
    if (is_float($v)) return ['doubleValue'=>$v];
    if (is_bool($v)) return ['booleanValue'=>$v];
    if ($v===null) return ['nullValue'=>null];
    if (is_array($v)) {
        if (array_is_list($v)) return ['arrayValue'=>['values'=>array_map('fo_fs_value',$v)]];
        $fields=[]; foreach($v as $k=>$x)$fields[$k]=fo_fs_value($x);
        return ['mapValue'=>['fields'=>$fields]];
    }
    throw new InvalidArgumentException('Unsupported Firestore value.');
}
function fo_fs_decode(array $fields): array {
    $out=[];
    foreach($fields as $k=>$v) {
        foreach(['stringValue','integerValue','doubleValue','booleanValue','timestampValue'] as $t) if(array_key_exists($t,$v)){$out[$k]=$v[$t];continue 2;}
        if(isset($v['nullValue'])){$out[$k]=null;continue;}
        if(isset($v['mapValue']['fields'])){$out[$k]=fo_fs_decode($v['mapValue']['fields']);continue;}
        if(isset($v['arrayValue']['values'])){$out[$k]=array_map(function($x){return fo_fs_decode(['x'=>$x])['x'] ?? null;},$v['arrayValue']['values']);continue;}
        $out[$k]=null;
    }
    return $out;
}
function fo_fs(string $method,string $path,?array $payload=null,array $query=[]): array {
    $url=fo_firestore_url($path);
    if($query)$url.='?'.http_build_query($query);
    $headers=['Authorization: Bearer '.fo_google_access_token(),'Accept: application/json'];
    $body=null;
    if($payload!==null){$headers[]='Content-Type: application/json';$body=json_encode($payload,JSON_THROW_ON_ERROR);}
    $ctx=stream_context_create(['http'=>['method'=>$method,'header'=>implode("\r\n",$headers),'content'=>$body ?? '', 'timeout'=>20,'ignore_errors'=>true]]);
    $raw=@file_get_contents($url,false,$ctx);$line=$http_response_header[0] ?? '';preg_match('/\s(\d{3})\s/',$line,$m);$status=(int)($m[1] ?? 0);
    if($status===404) return [];
    if($status<200||$status>=300) {
        $responseIsString=is_string($raw);
        $responseBody=$responseIsString ? $raw : '';
        $errorData=$responseIsString ? json_decode($responseBody,true) : null;
        $jsonError=$responseIsString ? json_last_error_msg() : 'response body unavailable';
        // Google normally returns {error:{code,message,status,details}}, but
        // retain a safe structural fallback in case an intermediary wraps it.
        $errorNode=is_array($errorData) ? ($errorData['error'] ?? $errorData) : null;
        $detail=is_array($errorNode) ? (string)($errorNode['message'] ?? '') : '';
        if($detail==='') $detail='No additional error details were returned.';
        $safeErrorShape=[
            'json_root_type'=>is_array($errorData) ? (array_is_list($errorData) ? 'array' : 'object') : gettype($errorData),
            'json_root_keys'=>is_array($errorData) ? array_slice(array_keys($errorData),0,20) : [],
            'error_node_type'=>gettype($errorNode),
            'error_node_keys'=>is_array($errorNode) ? array_slice(array_keys($errorNode),0,30) : [],
            'top_level_message'=>is_array($errorData) && isset($errorData['message']) && is_string($errorData['message']) ? substr($errorData['message'],0,500) : null,
            'nested_error_message'=>$detail
        ];
        if(strlen($detail)>500) $detail=substr($detail,0,500);
        $responseContentType=null;
        $responseHeaderCount=0;
        foreach(($http_response_header ?? []) as $responseHeader) {
            $responseHeaderCount++;
            if(stripos($responseHeader,'Content-Type:')===0) {
                $responseContentType=trim(substr($responseHeader,13));
            }
        }

        // Log the Firestore error response body for diagnosis. This is limited to
        // failed responses and capped at 4 KB; request payloads and credentials are never logged.
        $diagnostic=[
            'event'=>'firestore_request_failed',
            'method'=>$method,
            'path'=>$path,
            'http_status'=>$status,
            'response_is_string'=>$responseIsString,
            'response_body_bytes'=>strlen($responseBody),
            'response_body_raw'=>substr($responseBody,0,4096),
            'response_body_truncated'=>strlen($responseBody)>4096,
            'response_content_type'=>$responseContentType,
            'response_header_count'=>$responseHeaderCount,
            'response_json_error'=>$jsonError,
            'google_error_code'=>is_array($errorNode) ? ($errorNode['code'] ?? null) : null,
            'google_error_status'=>is_array($errorNode) ? ($errorNode['status'] ?? null) : null,
            'google_error_message'=>$detail,
            'response_error_shape'=>$safeErrorShape
        ];
        if($path===':runQuery' && is_array($payload['structuredQuery'] ?? null)) {
            $sq=$payload['structuredQuery'];
            $diagnostic['query_shape']=[
                'collection'=>$sq['from'][0]['collectionId'] ?? null,
                'filter_field'=>$sq['where']['fieldFilter']['field']['fieldPath'] ?? null,
                'filter_operator'=>$sq['where']['fieldFilter']['op'] ?? null,
                'order_field'=>$sq['orderBy'][0]['field']['fieldPath'] ?? null,
                'order_direction'=>$sq['orderBy'][0]['direction'] ?? null,
                'limit'=>$sq['limit'] ?? null
            ];
        }
        error_log('[FEC_FIRESTORE] '.json_encode($diagnostic,JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE));
        throw new RuntimeException('Firestore request failed (HTTP '.$status.'): '.$detail);
    }
    return is_string($raw)&&$raw!=='' ? (json_decode($raw,true) ?: []) : [];
}
function fo_fs_get(string $path): array { return fo_fs('GET',$path); }
function fo_fs_create(string $path,array $fields): array {
    $parts=explode('/',$path);$id=array_pop($parts);$parent=implode('/',$parts);
    return fo_fs('POST',$parent,['fields'=>array_map('fo_fs_value',$fields)],['documentId'=>$id]);
}
function fo_fs_set(string $path,array $fields): array {
    $encoded=[];foreach($fields as $k=>$v)$encoded[$k]=fo_fs_value($v);
    $mask=[];foreach(array_keys($fields) as $k)$mask[]='updateMask.fieldPaths='.$k;
    $url=fo_firestore_url($path).'?'.implode('&',array_map(fn($k)=>'updateMask.fieldPaths='.rawurlencode($k),array_keys($fields)));
    $headers=['Authorization: Bearer '.fo_google_access_token(),'Content-Type: application/json','Accept: application/json'];
    $ctx=stream_context_create(['http'=>['method'=>'PATCH','header'=>implode("\r\n",$headers),'content'=>json_encode(['fields'=>$encoded]),'timeout'=>20,'ignore_errors'=>true]]);
    $raw=@file_get_contents($url,false,$ctx);$line=$http_response_header[0] ?? '';preg_match('/\s(\d{3})\s/',$line,$m);$status=(int)($m[1]??0);
    if($status<200||$status>=300)throw new RuntimeException('Firestore update failed (HTTP '.$status.').');
    return json_decode((string)$raw,true) ?: [];
}
function fo_fs_delete(string $path): void { fo_fs('DELETE',$path); }
function fo_verify_firebase_user(string $idToken): array {
    if($idToken==='') throw new RuntimeException('Sign in to your Flexi account first.');
    $r=fo_http('POST','https://identitytoolkit.googleapis.com/v1/accounts:lookup?key='.FLEXI_OAUTH_API_KEY,['Content-Type: application/json'],json_encode(['idToken'=>$idToken]));
    $u=$r['users'][0] ?? null;
    if(!is_array($u)||empty($u['localId']))throw new RuntimeException('Your Flexi login session could not be verified.');
    return ['uid'=>(string)$u['localId'],'email'=>(string)($u['email']??''),'name'=>(string)($u['displayName']??''),'photoURL'=>(string)($u['photoUrl']??'')];
}
function fo_require_admin(array $user): void {
    $emails=array_filter(array_map('trim',explode(',',getenv('FLEXI_OAUTH_ADMIN_EMAILS') ?: '')));
    $uids=array_filter(array_map('trim',explode(',',getenv('FLEXI_OAUTH_ADMIN_UIDS') ?: '')));
    $hasExplicitAllowlist = count($emails) > 0 || count($uids) > 0;
    $allowed=($user['email']!=='' && in_array(strtolower($user['email']),array_map('strtolower',$emails),true)) || in_array($user['uid'],$uids,true);

    // If the host has configured an explicit connector-admin allowlist, it remains authoritative.
    // Otherwise, use the same admins/{uid} record already required by the F.E.CAdminpanel login.
    if (!$hasExplicitAllowlist) {
        $adminRecord = fo_fs_get('admins/'.rawurlencode($user['uid']));
        $allowed = !empty($adminRecord['fields']);
    }
    if(!$allowed) throw new RuntimeException('This Flexi account is not authorised to manage connector platforms.');
}
/**
 * Validate a public HTTPS host before retrieving a Client ID Metadata Document.
 * CIMD permits clients to host metadata on their own domains; do not hardcode
 * individual AI providers. Reject IP literals and non-public DNS destinations.
 */
function fo_cimd_host_is_public(string $host): bool {
    $host=strtolower(rtrim($host,'.'));
    if ($host==='' || $host==='localhost' || str_contains($host,':')) return false;
    if (filter_var($host,FILTER_VALIDATE_IP)) return false;
    if (!preg_match('/^(?=.{1,253}$)[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$/D',$host)) return false;
    $records=@dns_get_record($host,DNS_A|DNS_AAAA);
    if (!is_array($records) || !$records) return false;
    $found=false;
    foreach($records as $record) {
        $ip=(string)($record['ip']??$record['ipv6']??'');
        if ($ip==='') continue;
        $found=true;
        if (!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)) return false;
    }
    return $found;
}
/**
 * Resolve either a registered DCR client or a standards-based Client ID
 * Metadata Document (CIMD). Provider domains and callback hosts are not
 * hardcoded: every metadata document and callback is independently validated.
 */
function fo_require_client(string $clientId): array {
    // Existing DCR clients use unpredictable server-issued identifiers.
    if (preg_match('/^[A-Za-z0-9_-]{20,100}$/D',$clientId)) {
        $doc=fo_fs_get('oauthClients/'.$clientId);
        $f=fo_fs_decode($doc['fields']??[]);
        if(!$f || empty($f['active']))throw new RuntimeException('This platform is not registered or is disabled.');
        return $f;
    }

    // CIMD client_id is the HTTPS URL of the client's metadata document.
    if (strlen($clientId)>2048) throw new RuntimeException('Invalid client_id.');
    $parts=parse_url($clientId);
    if (!is_array($parts) || ($parts['scheme']??'')!=='https' ||
        empty($parts['host']) || isset($parts['user']) || isset($parts['pass']) ||
        isset($parts['port']) || isset($parts['fragment']) || isset($parts['query'])) {
        throw new RuntimeException('Invalid client_id: use a valid HTTPS Client ID Metadata Document URL or a registered client identifier.');
    }
    $host=strtolower((string)$parts['host']);
    if (!fo_cimd_host_is_public($host)) throw new RuntimeException('Client metadata host is not publicly reachable.');
    $ctx=stream_context_create(['http'=>[
        'method'=>'GET',
        'header'=>"Accept: application/json\r\n",
        'timeout'=>8,
        'ignore_errors'=>true,
        'follow_location'=>0,
        'max_redirects'=>0
    ]]);
    $raw=@file_get_contents($clientId,false,$ctx);
    $line=$http_response_header[0]??'';
    if (!preg_match('/\s200\s/',$line) || !is_string($raw) || strlen($raw)>65536) {
        throw new RuntimeException('Client metadata could not be retrieved securely (HTTP 200 required; redirects are not followed).');
    }
    $meta=json_decode($raw,true);
    if (!is_array($meta) || array_is_list($meta) ||
        ($meta['client_id']??null)!==$clientId ||
        !is_string($meta['client_name']??null) || trim($meta['client_name'])==='' ||
        strlen($meta['client_name'])>120 ||
        !is_array($meta['redirect_uris']??null) || !$meta['redirect_uris'] ||
        !in_array('none',$meta['token_endpoint_auth_methods_supported']??[$meta['token_endpoint_auth_method']??'none'],true)) {
        throw new RuntimeException('Client metadata is invalid or does not describe a public OAuth client.');
    }

    $redirects=[];
    foreach($meta['redirect_uris'] as $uri) {
        if (!is_string($uri) || $uri==='' || strlen($uri)>2048) continue;
        $u=parse_url($uri);
        if (!is_array($u) || isset($u['user']) || isset($u['pass']) || isset($u['fragment']) ||
            empty($u['scheme']) || empty($u['host'])) continue;
        $scheme=strtolower((string)$u['scheme']);
        $callbackHost=strtolower(rtrim((string)$u['host'],'.'));
        $https=$scheme==='https' && !isset($u['port']);
        $loopbackHttp=$scheme==='http' && in_array($callbackHost,['localhost','127.0.0.1','[::1]','::1'],true);
        if ($https || $loopbackHttp) $redirects[]=$uri;
    }
    $redirects=array_values(array_unique($redirects));
    if (!$redirects) throw new RuntimeException('Client metadata contains no permitted HTTPS or loopback redirect URI.');

    $requestedScopes=$meta['scope']??implode(' ',FLEXI_OAUTH_SCOPES);
    if (!is_string($requestedScopes)) throw new RuntimeException('Client metadata scope must be a space-delimited string.');
    $scopes=array_values(array_unique(preg_split('/\s+/',trim($requestedScopes))?:[]));
    if (!$scopes || array_diff($scopes,FLEXI_OAUTH_SCOPES)) {
        throw new RuntimeException('Client requested scopes that are not supported by Flexi Educational Consult.');
    }
    return [
        'name'=>trim($meta['client_name']),
        'logo_url'=>(string)($meta['logo_uri']??''),
        'redirect_uris'=>$redirects,
        'scopes'=>$scopes,
        'client_type'=>'public',
        'token_endpoint_auth_method'=>'none',
        'active'=>true,
        'cimd'=>true
    ];
}
function fo_json_error(Throwable $e,int $status=400): never { fo_json(['error'=>'invalid_request','error_description'=>$e->getMessage()],$status); }
