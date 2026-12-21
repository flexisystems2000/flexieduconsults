<?php
declare(strict_types=1);
require_once __DIR__.'/includes/oauth-server.php';

/**
 * Flexi Educational Consult — ChatGPT MCP endpoint.
 * Stateless Streamable HTTP JSON-RPC transport. Read-only tools are bound to
 * the Firebase UID stored in the verified FEC OAuth access token.
 */
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function mcp_reply(array $payload, int $status=200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function mcp_error(string|int|null $id, int $code, string $message): never {
    mcp_reply(['jsonrpc'=>'2.0','id'=>$id,'error'=>['code'=>$code,'message'=>$message]]);
}
function mcp_result(string|int|null $id, mixed $result): never {
    mcp_reply(['jsonrpc'=>'2.0','id'=>$id,'result'=>$result]);
}
function mcp_uid_context(): array {
    $token=fo_bearer();
    if($token==='') throw new RuntimeException('A valid FEC OAuth bearer token is required.');
    $doc=fo_fs_get('oauthTokens/'.hash('sha256',$token));
    $t=fo_fs_decode($doc['fields']??[]);
    if(!$t || !empty($t['revoked']) || (int)($t['expires_at']??0)<time()) {
        throw new RuntimeException('The FEC access token is invalid, expired, or revoked.');
    }
    if (!empty($t['resource']) && $t['resource'] !== 'https://flexieduconsult.com.ng/mcp') throw new RuntimeException('This access token was issued for a different resource.');
    return $t;
}
function mcp_need_scope(array $t,string $scope): void {
    if(!in_array($scope,$t['scopes']??[],true)) throw new RuntimeException('This connection has not been granted the '.$scope.' permission.');
}
function mcp_attempt_rows(string $uid,int $limit): array {
    $query=['structuredQuery'=>[
        'from'=>[['collectionId'=>'leaderboard']],
        'where'=>['fieldFilter'=>['field'=>['fieldPath'=>'uid'],'op'=>'EQUAL','value'=>['stringValue'=>$uid]]],
        'orderBy'=>[['field'=>['fieldPath'=>'timestamp'],'direction'=>'DESCENDING']],
        'limit'=>$limit
    ]];
    $rows=fo_fs('POST',':runQuery',$query);$out=[];
    foreach($rows as $row) {
        if(empty($row['document'])) continue;
        $d=$row['document'];$f=fo_fs_decode($d['fields']??[]);
        $out[]=[
            'attempt_id'=>$f['attemptId']??basename($d['name']),
            'exam'=>$f['exam']??null,
            'score'=>$f['rawScore']??$f['score']??null,
            'percentage'=>$f['percentage']??null,
            'total_questions'=>$f['totalQuestions']??null,
            'time_taken_seconds'=>$f['speedSec']??null,
            'subject_scores'=>$f['subjectScores']??[],
            'questions'=>$f['questions']??[],
            'answers'=>$f['answers']??[],
            'marking_authority'=>$f['markingAuthority']??null,
            'marking_status'=>$f['markingStatus']??null,
            'submitted_at'=>$f['timestamp']??null
        ];
    }
    return $out;
}
function mcp_result_rows(string $uid): array {
    $rows=mcp_attempt_rows($uid,100);$out=[];
    foreach($rows as $r) $out[]=[
        'exam'=>$r['exam']??null,
        'score'=>$r['score']??null,
        'percentage'=>$r['percentage']??null,
        'subject_scores'=>$r['subject_scores']??[],
        'taken_at'=>$r['submitted_at']??null
    ];
    return $out;
}
function mcp_tool_specs(): array {
    return [
        ['name'=>'get_my_profile','description'=>'Read the basic profile belonging to the Flexi account that authorised this connection.','inputSchema'=>['type'=>'object','properties'=>new stdClass(),'additionalProperties'=>false]],
        ['name'=>'get_my_results','description'=>'Read result summaries belonging only to the Flexi account that authorised this connection. Requires results:read.','inputSchema'=>['type'=>'object','properties'=>new stdClass(),'additionalProperties'=>false]],
        ['name'=>'get_my_cbt_attempts','description'=>'Read submitted CBT attempts belonging only to the Flexi account that authorised this connection. Includes available score, subject breakdown, questions and answers. Requires attempts:read.','inputSchema'=>['type'=>'object','properties'=>['limit'=>['type'=>'integer','minimum'=>1,'maximum'=>25,'default'=>10]],'additionalProperties'=>false]]
    ];
}

if(($_SERVER['REQUEST_METHOD']??'')!=='POST') {
    header('Allow: POST');
    mcp_reply(['error'=>'method_not_allowed','message'=>'Use POST with the MCP Streamable HTTP JSON-RPC transport.'],405);
}
$raw=file_get_contents('php://input') ?: '';
if(strlen($raw)>1048576) mcp_reply(['error'=>'payload_too_large'],413);
$request=json_decode($raw,true);
if(!is_array($request) || ($request['jsonrpc']??'')!=='2.0' || !isset($request['method'])) {
    mcp_error(null,-32600,'Invalid JSON-RPC request.');
}
$id=array_key_exists('id',$request) ? ((is_string($request['id'])||is_int($request['id'])) ? $request['id'] : null) : null;
$method=(string)$request['method'];
$params=is_array($request['params']??null)?$request['params']:[];
if($id===null && array_key_exists('id',$request)) mcp_error(null,-32600,'Invalid JSON-RPC id.');
if($id===null) { http_response_code(202); exit; } // notifications

try {
    $tokenContext=mcp_uid_context();
    if($method==='initialize') {
        mcp_result($id,[
            'protocolVersion'=>'2025-03-26',
            'capabilities'=>['tools'=>['listChanged'=>false]],
            'serverInfo'=>['name'=>'Flexi Educational Consult','version'=>'1.0.0'],
            'instructions'=>'Use only the connected student account. The available tools never accept another student UID or student identifier. Results are returned only when the corresponding FEC permission has been granted.'
        ]);
    }
    if($method==='ping') mcp_result($id,new stdClass());
    if($method==='tools/list') mcp_result($id,['tools'=>mcp_tool_specs()]);
    if($method==='resources/list') mcp_result($id,['resources'=>[]]);
    if($method==='prompts/list') mcp_result($id,['prompts'=>[]]);
    if($method!=='tools/call') mcp_error($id,-32601,'Method not found.');

    $token=$tokenContext;
    $name=(string)($params['name']??'');
    $args=is_array($params['arguments']??null)?$params['arguments']:[];
    if($name==='get_my_profile') {
        mcp_need_scope($token,'profile:read');
        $doc=fo_fs_get('profiles/'.rawurlencode((string)$token['uid']));
        $p=fo_fs_decode($doc['fields']??[]);
        $data=['uid'=>$token['uid'],'display_name'=>$p['displayName']??$p['name']??null,'email'=>$p['email']??null,'photo_url'=>$p['photoURL']??null];
    } elseif($name==='get_my_results') {
        mcp_need_scope($token,'results:read');
        $data=['results'=>mcp_result_rows((string)$token['uid'])];
    } elseif($name==='get_my_cbt_attempts') {
        mcp_need_scope($token,'attempts:read');
        $limit=max(1,min(25,(int)($args['limit']??10)));
        $data=['attempts'=>mcp_attempt_rows((string)$token['uid'],$limit),'limit'=>$limit];
    } else {
        mcp_error($id,-32602,'Unknown tool name.');
    }
    $encoded=json_encode($data,JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE);
    mcp_result($id,['content'=>[['type'=>'text','text'=>$encoded]],'structuredContent'=>$data,'isError'=>false]);
} catch(Throwable $e) {
    $message=$e->getMessage();
    if (str_contains($message,'bearer token') || str_contains($message,'access token') || str_contains($message,'different resource')) {
        header('WWW-Authenticate: Bearer resource_metadata="https://flexieduconsult.com.ng/.well-known/oauth-protected-resource/mcp"');
        mcp_reply(['error'=>'invalid_token','error_description'=>'Connect or reconnect your Flexi Educational Consult account.'],401);
    }
    if (str_contains($message,'permission') || str_contains($message,'granted')) {
        header('WWW-Authenticate: Bearer error="insufficient_scope"');
        mcp_reply(['error'=>'insufficient_scope','error_description'=>$message],403);
    }
    mcp_result($id,['content'=>[['type'=>'text','text'=>$message]],'isError'=>true]);
}
