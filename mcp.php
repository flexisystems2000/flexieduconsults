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
    if (($t['resource']??'') !== 'https://www.flexieduconsult.com.ng/mcp') throw new RuntimeException('This access token was issued for a different resource.');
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
            'date'=>isset($f['timestamp']) ? (is_numeric($f['timestamp']) ? gmdate('c',(int)floor(((float)$f['timestamp'])/1000)) : $f['timestamp']) : null,
            'exam'=>$f['exam']??null,
            'score'=>$f['rawScore']??$f['score']??null,
            'percentage'=>$f['percentage']??null,
            'time_taken_seconds'=>$f['speedSec']??null,
            'subject_scores'=>$f['subjectScores']??[]
        ];
    }
    return $out;
}
function mcp_question_options(array $q): array {
    foreach(['options','choices'] as $key) {
        if(!isset($q[$key])) continue;
        $v=$q[$key];
        if(is_array($v)) return $v;
        if(is_string($v)) { $decoded=json_decode($v,true); if(is_array($decoded)) return $decoded; }
    }
    $out=[];
    foreach(['optionA'=>'A','optionB'=>'B','optionC'=>'C','optionD'=>'D','optionE'=>'E','a'=>'A','b'=>'B','c'=>'C','d'=>'D','e'=>'E'] as $key=>$letter) if(array_key_exists($key,$q)) $out[$letter]=$q[$key];
    return $out;
}
function mcp_question_text(array $q): string {
    foreach(['question','text','q_text','question_text'] as $key) if(isset($q[$key]) && is_scalar($q[$key])) return trim((string)$q[$key]);
    return '';
}
function mcp_answer_value(mixed $v): mixed {
    if(is_array($v)) foreach(['answer','selectedAnswer','selected_answer','option','value'] as $key) if(array_key_exists($key,$v)) return $v[$key];
    return is_scalar($v) ? $v : null;
}
function mcp_get_attempt_questions(string $uid,string $attemptId,string $subject,int $page,int $limit): array {
    $doc=fo_fs_get('leaderboard/'.rawurlencode($attemptId));
    if(empty($doc['fields'])) throw new RuntimeException('Attempt not found.');
    $record=fo_fs_decode($doc['fields']);
    if(!isset($record['uid']) || !hash_equals((string)$record['uid'],$uid)) throw new RuntimeException('This attempt does not belong to the connected student.');
    $allQuestions=is_array($record['questions']??null)?$record['questions']:[];
    $allAnswers=is_array($record['answers']??null)?$record['answers']:[];
    $subjectKey=null;
    foreach(array_keys($allQuestions) as $key) if(strcasecmp((string)$key,$subject)===0) { $subjectKey=$key; break; }
    if($subjectKey===null) throw new RuntimeException('No questions were found for that subject in this attempt.');
    $questions=$allQuestions[$subjectKey];
    if(!is_array($questions)) throw new RuntimeException('Saved questions for this subject have an unsupported format.');
    if(!array_is_list($questions)) $questions=array_values($questions);
    $answerSubject=[];
    foreach($allAnswers as $key=>$value) if(strcasecmp((string)$key,(string)$subjectKey)===0 && is_array($value)) { $answerSubject=$value; break; }
    $offset=($page-1)*$limit;$items=[];
    foreach(array_slice($questions,$offset,$limit,true) as $index=>$q) {
        if(!is_array($q)) continue;
        $correct=null;
        foreach(['correctAnswer','correct_answer','answer','correctOption','correct_option','answerKey','answer_key'] as $key) if(array_key_exists($key,$q)) { $correct=$q[$key]; break; }
        $items[]=[
            'question'=>mcp_question_text($q),
            'options'=>mcp_question_options($q),
            'your_answer'=>mcp_answer_value($answerSubject[$index]??$answerSubject[(string)$index]??null),
            'correct_answer'=>$correct
        ];
    }
    return ['attempt_id'=>$attemptId,'subject'=>(string)$subjectKey,'page'=>$page,'limit'=>$limit,'questions'=>$items,'has_more'=>($offset+$limit)<count($questions)];
}
function mcp_result_rows(string $uid): array {
    $rows=mcp_attempt_rows($uid,100);$out=[];
    foreach($rows as $r) $out[]=['exam'=>$r['exam']??null,'score'=>$r['score']??null,'percentage'=>$r['percentage']??null,'subject_scores'=>$r['subject_scores']??[],'taken_at'=>$r['date']??null];
    return $out;
}
function mcp_tool_specs(): array {
    return [
        ['name'=>'get_my_profile','description'=>'Read the basic profile belonging to the Flexi account that authorised this connection.','inputSchema'=>['type'=>'object','properties'=>new stdClass(),'additionalProperties'=>false]],
        ['name'=>'get_my_results','description'=>'Read result summaries belonging only to the Flexi account that authorised this connection. Requires results:read.','inputSchema'=>['type'=>'object','properties'=>new stdClass(),'additionalProperties'=>false]],
        ['name'=>'get_my_cbt_attempts','description'=>'Return compact summaries only: attempt ID, date, exam, score, time taken and subject scores. Never returns question or answer content. Requires attempts:read.','inputSchema'=>['type'=>'object','properties'=>['limit'=>['type'=>'integer','minimum'=>1,'maximum'=>10,'default'=>5]],'additionalProperties'=>false]],
        ['name'=>'get_attempt_questions','description'=>'Fetch one page of questions for a subject in one CBT attempt, only when question review is requested. Server verifies ownership against the connected student. Returns question, options, student answer and correct answer only; no provenance, tags or repeated passage. Maximum 10 questions per page. Requires attempts:read.','inputSchema'=>['type'=>'object','properties'=>['attempt_id'=>['type'=>'string','minLength'=>12,'maxLength'=>100],'subject'=>['type'=>'string','minLength'=>1,'maxLength'=>120],'page'=>['type'=>'integer','minimum'=>1,'default'=>1],'limit'=>['type'=>'integer','minimum'=>1,'maximum'=>10,'default'=>10]],'required'=>['attempt_id','subject'],'additionalProperties'=>false]]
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
        $limit=max(1,min(10,(int)($args['limit']??5)));
        $data=['attempts'=>mcp_attempt_rows((string)$token['uid'],$limit),'limit'=>$limit];
    } elseif($name==='get_attempt_questions') {
        mcp_need_scope($token,'attempts:read');
        $attemptId=trim((string)($args['attempt_id']??''));
        $subject=trim((string)($args['subject']??''));
        if(!preg_match('/^[A-Za-z0-9_-]{12,100}$/D',$attemptId)) mcp_error($id,-32602,'A valid attempt_id is required.');
        if($subject==='') mcp_error($id,-32602,'A subject is required.');
        $page=max(1,(int)($args['page']??1));
        $limit=max(1,min(10,(int)($args['limit']??10)));
        $data=mcp_get_attempt_questions((string)$token['uid'],$attemptId,$subject,$page,$limit);
    } else {
        mcp_error($id,-32602,'Unknown tool name.');
    }
    $encoded=json_encode($data,JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE);
    mcp_result($id,['content'=>[['type'=>'text','text'=>$encoded]],'structuredContent'=>$data,'isError'=>false]);
} catch(Throwable $e) {
    $message=$e->getMessage();
    if (str_contains($message,'bearer token') || str_contains($message,'access token') || str_contains($message,'different resource')) {
        header('WWW-Authenticate: Bearer resource_metadata="https://www.flexieduconsult.com.ng/.well-known/oauth-protected-resource/mcp"');
        mcp_reply(['error'=>'invalid_token','error_description'=>'Connect or reconnect your Flexi Educational Consult account.'],401);
    }
    if (str_contains($message,'permission') || str_contains($message,'granted')) {
        header('WWW-Authenticate: Bearer error="insufficient_scope"');
        mcp_reply(['error'=>'insufficient_scope','error_description'=>$message],403);
    }
    mcp_result($id,['content'=>[['type'=>'text','text'=>$message]],'isError'=>true]);
}
