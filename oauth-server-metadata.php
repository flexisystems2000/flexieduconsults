<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
$base='https://flexieduconsult.com.ng';
echo json_encode([
 'issuer'=>$base,
 'authorization_endpoint'=>$base.'/oauth-authorize',
 'token_endpoint'=>$base.'/oauth-token',
 'response_types_supported'=>['code'],
 'grant_types_supported'=>['authorization_code'],
 'token_endpoint_auth_methods_supported'=>['client_secret_post','none'],
 'code_challenge_methods_supported'=>['S256'],
 'scopes_supported'=>['profile:read','results:read','attempts:read']
],JSON_UNESCAPED_SLASHES);
