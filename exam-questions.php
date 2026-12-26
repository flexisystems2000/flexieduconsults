<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
set_time_limit(0);
ignore_user_abort(true);

function respond(array $data, int $status=200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['success'=>false,'error'=>'POST required'],405);
$input=json_decode(file_get_contents('php://input'),true) ?: [];
$subject=trim((string)($input['subject'] ?? ''));
$exam=strtoupper(trim((string)($input['examType'] ?? 'JAMB')));
$year=preg_match('/^20\d{2}$/',(string)($input['year'] ?? '')) ? (string)$input['year'] : '2024';
if ($subject==='') respond(['success'=>false,'error'=>'Subject is required'],400);
$base='https://jamb-questions-server.onrender.com';
$bankMap=[
'use of english'=>'use_of_english.json','english'=>'use_of_english.json','english-language'=>'use_of_english.json','english language'=>'use_of_english.json',
'accounting'=>'accounting.json','financial accounting'=>'accounting.json','arabic'=>'arabic.json','arabic studies'=>'arabic.json',
'biology'=>'biology.json','chemistry'=>'chemistry.json','christian religious knowledge'=>'christian_religious_studies__crs_.json',
'christian religious studies'=>'christian_religious_studies__crs_.json','commerce'=>'commerce.json','computer studies'=>'computer_studies.json',
'computer science'=>'computer_studies.json','economics'=>'economics.json','fine art'=>'fine_art.json','fine arts'=>'fine_art.json',
'government'=>'government.json','literature in english'=>'literature_in_english.json','mathematics'=>'mathematics.json','physics'=>'physics.json','yoruba'=>'yoruba.json'
];
$slugMap=['Fine Art'=>'Fine Art','Yoruba'=>'Yoruba','Physics'=>'Physics','Economics'=>'Economics','Biology'=>'Biology','Literature in English'=>'Literature in English','Commerce'=>'Commerce','Mathematics'=>'Mathematics','Use of English'=>'english-language','Government'=>'Government','Accounting'=>'Accounting','Christian Religious Knowledge'=>'Christian Religious Knowledge','Computer Studies'=>'Computer Studies','Arabic Studies'=>'Arabic Studies','Chemistry'=>'Chemistry'];
$waecMap=['English Language'=>'english','Use of English'=>'english','Use Of English'=>'english','Mathematics'=>'mathematics','Civic Education'=>'civiledu','Biology'=>'biology','Chemistry'=>'chemistry','Physics'=>'physics','Economics'=>'economics','Government'=>'government','Commerce'=>'commerce','Financial Accounting'=>'accounting','Accounting'=>'accounting','Literature in English'=>'englishlit','Geography'=>'geography','Christian Religious Knowledge (CRK)'=>'crk','Christian Religious Knowledge'=>'crk','Islamic Religious Knowledge (IRK)'=>'irk','Insurance'=>'insurance','History'=>'history'];
$postMap=['English Language'=>'english','Financial Accounting'=>'accounting','Literature in English'=>'englishlit','Christian Religious Knowledge'=>'crk','Christian Religious Knowledge (CRK)'=>'crk','Islamic Religious Knowledge'=>'irk','Islamic Religious Knowledge (IRK)'=>'irk','Civic Education'=>'civiledu','Current Affairs'=>'currentaffairs'];

function addReq(array &$req,string $key,string $url,string $method='GET',?array $body=null): void {
    $req[$key]=['url'=>$url,'method'=>$method,'body'=>$body];
}
function getRows($json): array {
    if (!is_array($json)) return [];
    $rows=$json['questions'] ?? ($json['data']['questions'] ?? ($json['data'] ?? []));
    return is_array($rows) && array_is_list($rows) ? $rows : [];
}
function normOptions(array $q): array {
    $clean=static function($v): string {
        if (is_array($v)) return trim((string)($v['text'] ?? $v['option'] ?? $v['value'] ?? $v['label'] ?? $v['answer'] ?? ''));
        return trim((string)($v ?? ''));
    };
    foreach (['options','option','choices','answer_options','answerOptions'] as $key) {
        $s=$q[$key] ?? null;
        if (is_string($s)) { $d=json_decode($s,true); if (is_array($d)) $s=$d; }
        $values=[];
        if (is_array($s) && array_is_list($s)) $values=array_map($clean,$s);
        elseif (is_array($s)) {
            $nested=$s['options'] ?? $s['option'] ?? $s['choices'] ?? null;
            if (is_array($nested) && array_is_list($nested)) $values=array_map($clean,$nested);
            if (!$values) foreach (['A','B','C','D'] as $letter) $values[]=$clean($s[$letter] ?? $s[strtolower($letter)] ?? $s['option'.$letter] ?? $s['option_'.strtolower($letter)] ?? '');
        }
        if (count(array_filter($values,fn($v)=>$v!==''))) return array_slice($values,0,4);
    }
    $out=[];
    foreach (['A','B','C','D'] as $i=>$letter) $out[]=$clean($q['option'.($i+1)] ?? $q['option_'.strtolower($letter)] ?? $q['choice_'.strtolower($letter)] ?? $q['answer_'.strtolower($letter)] ?? '');
    return $out;
}
function normalizeRows(array $rows): array {
    $out=[];
    foreach ($rows as $q) {
        if (!is_array($q)) continue;
        $options=normOptions($q);
        $answer=strtoupper(trim((string)($q['correctAnswer'] ?? $q['correct_answer'] ?? $q['answer'] ?? $q['correctOption'] ?? $q['correct_option'] ?? $q['answerKey'] ?? $q['answer_key'] ?? $q['solution'] ?? 'A')));
        $raw=(string)($q['question'] ?? $q['text'] ?? $q['q_text'] ?? $q['question_text'] ?? $q['section'] ?? 'No question text provided.');
        $passage=$q['passage'] ?? $q['comprehension'] ?? $q['comprehensionPassage'] ?? $q['comprehension_passage'] ?? $q['passageText'] ?? $q['passage_text'] ?? $q['sectionPassage'] ?? ($q['metadata']['passage'] ?? null);
        if (!$passage && strlen(trim((string)($q['section'] ?? ''))) > 100) $passage=$q['section'];
        $topic=$q['topic'] ?? $q['topicName'] ?? ($q['metadata']['topic'] ?? $q['sectionType'] ?? '');
        $subtopic=$q['subtopic'] ?? ($q['metadata']['subtopic'] ?? '');
        $out[]=array_merge($q,[
            'question'=>$raw,'topic'=>$topic,'subtopic'=>$subtopic,'passage'=>$passage ?: null,
            'instruction'=>$q['instruction'] ?? $q['sectionInstruction'] ?? ($q['metadata']['instruction'] ?? null),
            'hasPassage'=>(bool)($q['hasPassage'] ?? $q['has_passage'] ?? $passage),
            'metadata'=>is_array($q['metadata'] ?? null)?$q['metadata']:[],
            'options'=>$options,'answer'=>substr($answer,0,1),
            'imageUrl'=>$q['imageUrl'] ?? $q['image_url'] ?? $q['image'] ?? $q['questionImage'] ?? $q['question_image'] ?? null,
            'questionNumber'=>$q['questionNumber'] ?? $q['question_number'] ?? $q['number'] ?? null,
            'explanation'=>$q['explanation'] ?? $q['solution_text'] ?? ''
        ]);
    }
    return $out;
}
function validRows(array $rows): array {
    return array_values(array_filter(normalizeRows($rows),fn($q)=>trim((string)$q['question'])!=='' && count(array_filter($q['options'],fn($v)=>trim((string)$v)!==''))===4));
}
function fingerprint(array $q): string {
    $clean=static fn($v)=>preg_replace('/\s+/',' ',trim(strtolower(strip_tags((string)$v))));
    return $clean($q['question']).'|'.implode('|',array_map($clean,$q['options'] ?? []));
}
function dedupe(array $groups): array {
    $out=[];$seen=[];
    foreach($groups as $group) foreach($group as $q) { $k=fingerprint($q); if(!isset($seen[$k])){$seen[$k]=true;$out[]=$q;} }
    return $out;
}
function choosePassage(array $rows,string $type): array {
    $groups=[];
    foreach($rows as $q) {
        $topic=strtolower(str_replace(['_',' '],'-',(string)($q['topic'] ?? $q['metadata']['topic'] ?? $q['sectionType'] ?? '')));
        $sub=strtolower((string)($q['subtopic'] ?? $q['metadata']['subtopic'] ?? ''));
        $passage=trim((string)($q['passage'] ?? $q['comprehension'] ?? $q['comprehensionPassage'] ?? $q['comprehension_passage'] ?? $q['passageText'] ?? $q['passage_text'] ?? $q['sectionPassage'] ?? $q['metadata']['passage'] ?? ''));
        $cloze=(bool)preg_match('/cloze|gap.?fill/i',$sub.' '.$passage);
        $match=$type==='cloze' ? ($cloze || str_contains($topic,'cloze')) : (($topic==='comprehension'||str_starts_with($topic,'comprehension-')) && !$cloze);
        if($match && $passage!=='') $groups[$passage][]=$q;
    }
    if(!$groups) return [];
    $group=array_values($groups)[array_rand($groups)];
    usort($group,fn($a,$b)=>(int)($a['questionNumber'] ?? 0)<=>(int)($b['questionNumber'] ?? 0));
    return $group;
}
function requestAll(array $requests): array {
    if (!function_exists('curl_multi_init')) respond(['success'=>false,'error'=>'PHP cURL extension is not enabled'],500);
    $mh=curl_multi_init(); $handles=[]; $results=[];
    foreach($requests as $key=>$r) {
        $ch=curl_init($r['url']);
        $opts=[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_HTTPHEADER=>['Accept: application/json','User-Agent: Flexi-CBT/1.0']];
        if($r['method']==='POST') { $opts[CURLOPT_POST]=true; $opts[CURLOPT_HTTPHEADER][]='Content-Type: application/json'; $opts[CURLOPT_POSTFIELDS]=json_encode($r['body'] ?? []); }
        curl_setopt_array($ch,$opts);
        curl_multi_add_handle($mh,$ch); $handles[$key]=$ch;
    }
    do {
        do { $status=curl_multi_exec($mh,$running); } while($status===CURLM_CALL_MULTI_PERFORM);
        if($running) { $selected=curl_multi_select($mh,1.0); if($selected===-1) usleep(1000); }
    } while($running && $status===CURLM_OK);
    foreach($handles as $key=>$ch) {
        $body=curl_multi_getcontent($ch); $code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
        $decoded=json_decode((string)$body,true);
        $results[$key]=['status'=>$code,'data'=>$decoded,'error'=>curl_error($ch)];
        curl_multi_remove_handle($mh,$ch); curl_close($ch);
    }
    curl_multi_close($mh);
    return $results;
}
$englishKey=strtolower(preg_replace('/[^a-z]/','',$subject));
$isEnglish=in_array($englishKey,['useofenglish','english','englishlanguage'],true);
$endpoint = $base . '/api/exam-questions';
$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['exam'=>$exam,'subject'=>$subject,'year'=>$year]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json','Accept: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 60
]);
$body = curl_exec($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);
if ($body === false) respond(['success'=>false,'error'=>'Question server unavailable','detail'=>$error],502);
$data = json_decode((string)$body,true);
if (!is_array($data)) respond(['success'=>false,'error'=>'Invalid question server response'],502);
if ($status < 200 || $status >= 300 || empty($data['success'])) {
    respond(['success'=>false,'error'=>$data['error'] ?? 'Question server failed','detail'=>$data['detail'] ?? null],$status >= 400 ? $status : 502);
}
$rows = validRows(getRows($data));
$target = $exam === 'JAMB' && $isEnglish ? 60 : 40;
if (count($rows) !== $target) respond(['success'=>false,'error'=>'Incomplete exam paper','required'=>$target,'received'=>count($rows)],503);
respond(['success'=>true,'data'=>$rows,'sections'=>$data['sections'] ?? null,'source'=>'question-server']);
