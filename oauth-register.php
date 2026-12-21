<?php
declare(strict_types=1);
require_once __DIR__.'/includes/oauth-server.php';

header('Cache-Control: no-store');
header('Pragma: no-cache');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    fo_json(['error'=>'invalid_request','error_description'=>'Use POST with a JSON registration request.'],405);
}

try {
    $raw=file_get_contents('php://input') ?: '';
    if ($raw==='' || strlen($raw)>65536) {
        fo_json(['error'=>'invalid_client_metadata','error_description'=>'Registration metadata is missing or too large.'],400);
    }
    $meta=json_decode($raw,true);
    if (!is_array($meta) || array_is_list($meta)) {
        fo_json(['error'=>'invalid_client_metadata','error_description'=>'A JSON object is required.'],400);
    }

    $redirects=$meta['redirect_uris'] ?? null;
    if (!is_array($redirects) || !$redirects || count($redirects)>20) {
        fo_json(['error'=>'invalid_redirect_uri','error_description'=>'Provide between 1 and 20 exact redirect_uris.'],400);
    }
    $safeRedirects=[];
    foreach ($redirects as $uri) {
        if (!is_string($uri) || $uri==='' || strlen($uri)>2048) {
            fo_json(['error'=>'invalid_redirect_uri','error_description'=>'Every redirect URI must be a valid URL string.'],400);
        }
        $p=parse_url($uri);
        if (!is_array($p) || isset($p['user']) || isset($p['pass']) || isset($p['fragment']) || isset($p['query']) ||
            empty($p['scheme']) || empty($p['host'])) {
            fo_json(['error'=>'invalid_redirect_uri','error_description'=>'Redirect URIs cannot contain credentials, query strings, or fragments.'],400);
        }
        $scheme=strtolower((string)$p['scheme']);
        $host=strtolower(rtrim((string)$p['host'],'.'));
        $isHttps=$scheme==='https' && !isset($p['port']);
        $isLoopbackHttp=$scheme==='http' && in_array($host,['localhost','127.0.0.1','[::1]','::1'],true);
        if (!$isHttps && !$isLoopbackHttp) {
            fo_json(['error'=>'invalid_redirect_uri','error_description'=>'Only HTTPS callbacks or HTTP loopback callbacks are allowed.'],400);
        }
        if (isset($p['port']) && ((int)$p['port']<1 || (int)$p['port']>65535)) {
            fo_json(['error'=>'invalid_redirect_uri','error_description'=>'The callback port is invalid.'],400);
        }
        if (in_array($uri,$safeRedirects,true)) {
            fo_json(['error'=>'invalid_redirect_uri','error_description'=>'Duplicate redirect URIs are not allowed.'],400);
        }
        $safeRedirects[]=$uri;
    }

    $authMethod=(string)($meta['token_endpoint_auth_method'] ?? 'none');
    if ($authMethod!=='none') {
        fo_json(['error'=>'invalid_client_metadata','error_description'=>'Only public clients using token_endpoint_auth_method=none are supported.'],400);
    }
    $grantTypes=$meta['grant_types'] ?? ['authorization_code'];
    $responseTypes=$meta['response_types'] ?? ['code'];
    if (!is_array($grantTypes) || !in_array('authorization_code',$grantTypes,true) ||
        array_diff($grantTypes,['authorization_code','refresh_token']) ||
        !is_array($responseTypes) || $responseTypes!==['code']) {
        fo_json(['error'=>'invalid_client_metadata','error_description'=>'Only the authorization_code grant and code response type are supported.'],400);
    }
    if (isset($meta['application_type']) && !in_array($meta['application_type'],['web','native'],true)) {
        fo_json(['error'=>'invalid_client_metadata','error_description'=>'application_type must be web or native.'],400);
    }

    $name=trim((string)($meta['client_name'] ?? ''));
    if ($name==='' || strlen($name)>120) {
        fo_json(['error'=>'invalid_client_metadata','error_description'=>'client_name is required and must be at most 120 characters.'],400);
    }
    $logo=(string)($meta['logo_uri'] ?? '');
    if ($logo!=='') {
        $lp=parse_url($logo);
        if (!is_array($lp) || strtolower((string)($lp['scheme']??''))!=='https' || empty($lp['host']) ||
            isset($lp['user']) || isset($lp['pass']) || isset($lp['fragment'])) {
            fo_json(['error'=>'invalid_client_metadata','error_description'=>'logo_uri must be an HTTPS URL.'],400);
        }
    }

    $requestedScopes=$meta['scope'] ?? implode(' ',FLEXI_OAUTH_SCOPES);
    if (!is_string($requestedScopes)) {
        fo_json(['error'=>'invalid_scope','error_description'=>'scope must be a space-delimited string.'],400);
    }
    $scopes=array_values(array_unique(preg_split('/\s+/',trim($requestedScopes)) ?: []));
    if (!$scopes || array_diff($scopes,FLEXI_OAUTH_SCOPES)) {
        fo_json(['error'=>'invalid_scope','error_description'=>'Only profile:read, results:read and attempts:read are available.'],400);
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

    fo_json([
        'client_id'=>$clientId,
        'client_id_issued_at'=>time(),
        'client_name'=>$name,
        'redirect_uris'=>$safeRedirects,
        'token_endpoint_auth_method'=>'none',
        'grant_types'=>['authorization_code'],
        'response_types'=>['code'],
        'scope'=>implode(' ',$scopes)
    ],201);
} catch (Throwable $e) {
    fo_json(['error'=>'invalid_client_metadata','error_description'=>$e->getMessage()],400);
}
