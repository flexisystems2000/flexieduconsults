<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
$base='https://www.flexieduconsult.com.ng';
echo json_encode([
 'resource'=>$base.'/mcp',
 'authorization_servers'=>[$base],
 'scopes_supported'=>['profile:read','results:read','attempts:read'],
 'bearer_methods_supported'=>['header']
],JSON_UNESCAPED_SLASHES);
