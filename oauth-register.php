<?php
declare(strict_types=1);
require_once __DIR__.'/includes/oauth-server.php';

header('Cache-Control: no-store');
header('Pragma: no-cache');

/**
 * Emit the DCR response and write the exact JSON request/response to Render logs.
 * This endpoint is public client registration; do not log request headers or tokens.
 */
function dcr_reply(array $data, int $status=200, string $rawRequest=''): never {
    $responseJson=json_encode($data, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    $diagnostic=[
        'event'=>'oauth_dcr_exchange',
        'http_status'=>$status,
        'request_json_raw'=>$rawRequest,
        'response_json_raw'=>$responseJson
    ];
    error_log('[FEC_OAUTH_DCR] '.json_encode($diagnostic, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo $responseJson;
    exit;
}
$raw='';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    dcr_reply(['error'=>'invalid_request','error_description'=>'Use POST with a JSON registration request.'],405,$raw);
}

try {
    $raw=file_get_contents('php://input') ?: '';
    if ($raw==='' || strlen($raw)>65536) {
        dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'Registration metadata is missing or too large.'],400,$raw);
    }
    $meta=json_decode($raw,true);
    if (!is_array($meta) || array_is_list($meta)) {
        dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'A JSON object is required.'],400,$raw);
    }

    $redirects=$meta['redirect_uris'] ?? null;
    if (!is_array($redirects) || !$redirects || count($redirects)>20) {
        dcr_reply(['error'=>'invalid_redirect_uri','error_description'=>'Provide between 1 and 20 exact redirect_uris.'],400,$raw);
    }
    $safeRedirects=[];
    foreach ($redirects as $uri) {
        if (!is_string($uri) || $uri==='' || strlen($uri)>2048) {
            dcr_reply(['error'=>'invalid_redirect_uri','error_description'=>'Every redirect URI must be a valid URL string.'],400,$raw);
        }
        $p=parse_url($uri);
        if (!is_array($p) || isset($p['user']) || isset($p['pass']) || isset($p['fragment']) ||
            empty($p['scheme']) || empty($p['host'])) {
            dcr_reply(['error'=>'invalid_redirect_uri','error_description'=>'Redirect URIs cannot contain credentials or fragments.'],400,$raw);
        }
        $scheme=strtolower((string)$p['scheme']);
        $host=strtolower(rtrim((string)$p['host'],'.'));
        $isHttps=$scheme==='https';
        $isLoopbackHttp=$scheme==='http' && in_array($host,['localhost','127.0.0.1','[::1]','::1'],true);
        if (!$isHttps && !$isLoopbackHttp) {
            dcr_reply(['error'=>'invalid_redirect_uri','error_description'=>'Only HTTPS callbacks or HTTP loopback callbacks are allowed.'],400,$raw);
        }
        if (isset($p['port']) && (!ctype_digit((string)$p['port']) || (int)$p['port']<1 || (int)$p['port']>65535)) {
            dcr_reply(['error'=>'invalid_redirect_uri','error_description'=>'The callback port is invalid.'],400,$raw);
        }
        if (in_array($uri,$safeRedirects,true)) {
            dcr_reply(['error'=>'invalid_redirect_uri','error_description'=>'Duplicate redirect URIs are not allowed.'],400,$raw);
        }
        $safeRedirects[]=$uri;
    }

    $authMethod=(string)($meta['token_endpoint_auth_method'] ?? 'none');
    if ($authMethod!=='none') {
        dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'Only public clients using token_endpoint_auth_method=none are supported.'],400,$raw);
    }
    $grantTypes=$meta['grant_types'] ?? ['authorization_code'];
    $responseTypes=$meta['response_types'] ?? ['code'];
    // Some clients declare refresh_token during DCR even when they can operate
    // with authorization_code only. Accept the declaration for registration
    // interoperability, but persist and advertise only the grant we implement.
    $allowedDeclaredGrants=['authorization_code','refresh_token'];
    if (!is_array($grantTypes) || !in_array('authorization_code',$grantTypes,true) ||
        array_diff($grantTypes,$allowedDeclaredGrants) ||
        count($grantTypes)!==count(array_unique($grantTypes)) ||
        !is_array($responseTypes) || $responseTypes!==['code']) {
        dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'Only authorization_code is implemented; refresh_token may be declared for client compatibility but is not issued.'],400,$raw);
    }
    if (isset($meta['application_type']) && !in_array($meta['application_type'],['web','native'],true)) {
        dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'application_type must be web or native.'],400,$raw);
    }

    $name=trim((string)($meta['client_name'] ?? ''));
    if ($name==='' || strlen($name)>120) {
        dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'client_name is required and must be at most 120 characters.'],400,$raw);
    }
    $logo=(string)($meta['logo_uri'] ?? '');
    if ($logo!=='') {
        $lp=parse_url($logo);
        if (!is_array($lp) || strtolower((string)($lp['scheme']??''))!=='https' || empty($lp['host']) ||
            isset($lp['user']) || isset($lp['pass']) || isset($lp['fragment'])) {
            dcr_reply(['error'=>'invalid_client_metadata','error_description'=>'logo_uri must be an HTTPS URL.'],400,$raw);
        }
    }

    $requestedScopes=$meta['scope'] ?? implode(' ',FLEXI_OAUTH_SCOPES);
    if (!is_string($requestedScopes)) {
        dcr_reply(['error'=>'invalid_scope','error_description'=>'scope must be a space-delimited string.'],400,$raw);
    }
    $scopes=array_values(array_unique(preg_split('/\s+/',trim($requestedScopes)) ?: []));
    if (!$scopes || array_diff($scopes,FLEXI_OAUTH_SCOPES)) {
        dcr_reply(['error'=>'invalid_scope','error_description'=>'Only profile:read, results:read and attempts:read are available.'],400,$raw);
    }

    $clientId='';
    for ($attempt=0;$attempt<3;$attempt++) {
        $candidate=fo_random(24);
        try {
            fo_fs_create('oauthClients/'.$candidate,[
                'name'=>$name,
                'logo_url'=>$logo,
                'redirect_uris'=>$safeRedirects,
                'scopes'=>$scopes,
                'client_type'=>'public',
                'token_endpoint_auth_method'=>'none',
                'grant_types'=>['authorization_code'],
                'active'=>true,
                'registration_type'=>'dcr',
                'created_at'=>time()
            ]);
            $clientId=$candidate;
            break;
        } catch (Throwable $e) {
            if ($attempt===2) throw $e;
        }
    }
    if ($clientId==='') throw new RuntimeException('Could not allocate a client identifier.');

    dcr_reply([
        'client_id'=>$clientId,
        'client_id_issued_at'=>time(),
        'client_name'=>$name,
        'redirect_uris'=>$safeRedirects,
        'token_endpoint_auth_method'=>'none',
        'grant_types'=>['authorization_code'],
        'response_types'=>['code'],
        'scope'=>implode(' ',$scopes)
    ],201,$raw);
} catch (Throwable $e) {
    dcr_reply(['error'=>'invalid_client_metadata','error_description'=>$e->getMessage()],400,$raw);
}
