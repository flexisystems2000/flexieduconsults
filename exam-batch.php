<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
set_time_limit(0);
ignore_user_abort(true);

function batchRespond(array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    batchRespond(['success' => false, 'error' => 'POST required'], 405);
}
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$subjects = $input['subjects'] ?? [];
$examType = strtoupper(trim((string)($input['examType'] ?? 'JAMB')));
if (!is_array($subjects) || !$subjects) {
    batchRespond(['success' => false, 'error' => 'A non-empty subjects array is required'], 400);
}
$subjects = array_values(array_unique(array_filter(array_map(
    static fn($subject) => trim((string)$subject),
    $subjects
))));
if (!$subjects || count($subjects) > 12) {
    batchRespond(['success' => false, 'error' => 'Provide between 1 and 12 valid subjects'], 400);
}
if (!function_exists('curl_multi_init')) {
    batchRespond(['success' => false, 'error' => 'PHP cURL extension is not enabled'], 500);
}

// Each subject is delegated to the established PHP assembler. All subject
// assemblers run concurrently; the browser makes only this one request.
$host = strtolower((string)($_SERVER['HTTP_HOST'] ?? 'www.flexieduconsult.com.ng'));
if (!in_array($host, ['www.flexieduconsult.com.ng', 'flexieduconsult.com.ng'], true)) {
    batchRespond(['success' => false, 'error' => 'Unexpected application host'], 400);
}
$scheme = 'https';
$endpoint = $scheme . '://' . $host . '/exam-questions';
$multi = curl_multi_init();
$handles = [];
foreach ($subjects as $index => $subject) {
    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json', 'User-Agent: Flexi-CBT-Batch/1.0'],
        CURLOPT_POSTFIELDS => json_encode([
            'subject' => $subject,
            'examType' => $examType,
            'year' => (string)random_int(2016, 2025)
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    ]);
    curl_multi_add_handle($multi, $ch);
    $handles[$index] = ['handle' => $ch, 'subject' => $subject];
}

do {
    do {
        $status = curl_multi_exec($multi, $running);
    } while ($status === CURLM_CALL_MULTI_PERFORM);
    if ($running) {
        $selected = curl_multi_select($multi, 1.0);
        if ($selected === -1) usleep(1000);
    }
} while ($running && $status === CURLM_OK);

$data = [];
$counts = [];
$errors = [];
foreach ($handles as $entry) {
    $ch = $entry['handle'];
    $subject = $entry['subject'];
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $raw = curl_multi_getcontent($ch);
    $payload = json_decode((string)$raw, true);
    if ($httpCode >= 200 && $httpCode < 300 && is_array($payload)
        && ($payload['success'] ?? false) === true && is_array($payload['data'] ?? null)) {
        $data[$subject] = $payload['data'];
        $counts[$subject] = count($payload['data']);
    } else {
        $data[$subject] = [];
        $counts[$subject] = 0;
        $errors[$subject] = [
            'httpStatus' => $httpCode,
            'message' => is_array($payload) ? ($payload['error'] ?? 'Subject assembler returned an invalid response') : 'Subject assembler returned invalid JSON'
        ];
        error_log('Flexi CBT batch subject failed [' . $subject . ']: HTTP ' . $httpCode . ' ' . substr((string)$raw, 0, 1000));
    }
    curl_multi_remove_handle($multi, $ch);
    curl_close($ch);
}
curl_multi_close($multi);

batchRespond([
    'success' => true,
    'data' => $data,
    'counts' => $counts,
    'errors' => $errors,
    'source' => 'php-parallel-batch'
]);
