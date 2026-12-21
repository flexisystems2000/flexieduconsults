<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
$base='https://www.flexieduconsult.com.ng';
echo json_encode([
 'issuer'=>$base,
 'authorization_endpoint'=>$base.'/oauth-authorize',
 'token_endpoint'=>$base.'/oauth-token',
 'registration_endpoint'=>$base.'/oauth-register',
 'response_types_supported'=>['code'],
 'client_id_metadata_document_supported'=>true,
 'token_endpoint_auth_methods_supported'=>['none','client_secret_post'],
 'grant_types_supported'=>['authorization_code'],
 'code_challenge_methods_supported'=>['S256'],
 'authorization_response_iss_parameter_supported'=>false,
 'scopes_supported'=>['profile:read','results:read','attempts:read']
],JSON_UNESCAPED_SLASHES);
