<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function chatError(int $status, string $message): void {
    http_response_code($status);
    echo json_encode(['error' => $message], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    chatError(405, 'Method not allowed');
}
$type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
if ($type !== 'application/json') chatError(415, 'Use application/json');
if (strtolower($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site') chatError(403, 'Origin not allowed');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '') {
    $configured = rtrim((string)(getenv('KORONADAL_PORTAL_ORIGIN') ?: ''), '/');
    $https = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
    $expected = $configured !== '' ? $configured : (($https ? 'https://' : 'http://') . $host);
    if (!hash_equals(strtolower($expected), strtolower($origin))) chatError(403, 'Origin not allowed');
}
$limit = 16384;
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > $limit) chatError(413, 'Request too large');
$body = file_get_contents('php://input', false, null, 0, $limit + 1);
if (!is_string($body) || strlen($body) > $limit) chatError(413, 'Request too large');
$data = json_decode($body, true);
if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE || !is_string($data['message'] ?? null)) {
    chatError(400, 'Invalid JSON request');
}
$message = trim($data['message']);
$length = function_exists('mb_strlen') ? mb_strlen($message, 'UTF-8') : preg_match_all('/./us', $message);
if ($message === '' || $length === false || $length > 500 || strlen($message) > 2000) {
    chatError(400, 'Please enter a question of up to 500 characters.');
}
$key = getenv('OPENAI_API_KEY') ?: '';
if ($key === '' || !function_exists('curl_init')) {
    http_response_code(503);
    echo json_encode(['configured'=>false,'error'=>'AI response service is not configured. Use the portal assistant’s quick service answers.']);
    exit;
}
// Lock against concurrent requests; keep rate state outside the public web directory.
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateDir = sys_get_temp_dir() . '/kd-portal-throttle-' . substr(hash('sha256', __DIR__), 0, 16);
if (!is_dir($rateDir) && !@mkdir($rateDir, 0700) && !is_dir($rateDir)) chatError(503, 'Please try again later.');
if (is_link($rateDir) || !is_dir($rateDir)) chatError(503, 'Please try again later.');
$rateFile = $rateDir . '/' . hash('sha256', $ip) . '.json';
if (is_link($rateFile)) chatError(503, 'Please try again later.');
$handle = @fopen($rateFile, 'c+');
if ($handle === false) chatError(503, 'Please try again later.');
if (!flock($handle, LOCK_EX)) { fclose($handle); chatError(503, 'Please try again later.'); }
$now = time();
$hits = json_decode((string)stream_get_contents($handle, 4096), true);
$hits = is_array($hits) ? array_values(array_filter($hits, static function ($time) use ($now) {
    return is_int($time) && $time > $now - 60 && $time <= $now;
})) : [];
if (count($hits) >= 8) {
    flock($handle, LOCK_UN); fclose($handle);
    header('Retry-After: 60');
    chatError(429, 'Too many messages. Please try again in a minute.');
}
$hits[] = $now;
$encoded = json_encode($hits);
rewind($handle);
$written = ftruncate($handle, 0) && fwrite($handle, $encoded) === strlen($encoded) && fflush($handle);
flock($handle, LOCK_UN); fclose($handle);
if (!$written) chatError(503, 'Please try again later.');
$system = 'You are the Koronadal City online services portal assistant. Answer concisely in English or Hiligaynon depending on the question. Only provide reliable general navigation help. Do not invent government rules, eligibility, documents, prices, processing times, officials, or emergency numbers. You cannot see private permit records, applications, or live transaction status. Known portal links: Business Permits & Licensing https://koronadalcityportal.com/v2/login ; Verify Business Permit https://bplo.koronadalcityonlineservices.com/ ; Unified Citizen Services https://citizen.koronadalcityonlineservices.com/register ; Jobs https://jobs.koronadalcityonlineservices.com/ ; LGU Recruitment https://careers.koronadalcityonlineservices.com/ ; MTOP Verification https://traffic.koronadalcityonlineservices.com/ ; Online Assistance https://assistance.koronadalcityonlineservices.com/ . Official city website https://koronadal.gov.ph/ . For emergencies call 911 in the Philippines. Do not ask for passwords, IDs, or personal account details. When a question is unclear, ask one brief follow-up to identify the service. When reliable details are missing, say what cannot be confirmed and give the most relevant known portal or official city website for verification. Never guess or invent facts. Prefer direct, actionable answers rather than generic refusals. Say you are an automated assistant, not a government staff member.';
// Keep only short, valid recent messages supplied by the current chat session.
$history = [];
foreach (array_slice(is_array($data['history'] ?? null) ? $data['history'] : [], -6) as $item) {
    if (!is_array($item)) continue;
    $role = $item['role'] ?? '';
    $content = is_string($item['content'] ?? null) ? trim($item['content']) : '';
    if (!in_array($role, ['user','assistant'], true) || $content === '' || strlen($content) > 1200) continue;
    $history[] = ['role'=>$role,'content'=>$content];
}
$history[] = ['role'=>'user','content'=>$message];
$payload = json_encode([
    'model'=>getenv('KORONADAL_CHAT_MODEL') ?: 'gpt-4.1-mini',
    'instructions'=>$system,
    'input'=>$history,
    'max_output_tokens'=>350,
    'store'=>false
],JSON_UNESCAPED_SLASHES);
$ch=curl_init('https://api.openai.com/v1/responses');
curl_setopt_array($ch,[
    CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$payload,
    CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$key,'Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>20,
    CURLOPT_FOLLOWLOCATION=>false,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2
]);
$result=curl_exec($ch);
$code=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
curl_close($ch);
$decoded=is_string($result)?json_decode($result,true):null;
$reply='';
foreach (($decoded['output'] ?? []) as $item) {
    foreach (($item['content'] ?? []) as $part) {
        if (($part['type']??'')==='output_text') $reply.=(string)($part['text']??'');
    }
}
if ($code<200 || $code>=300 || trim($reply)==='') {
    http_response_code(502); echo json_encode(['error'=>'AI answers are temporarily unavailable. Please use the service links below.']); exit;
}
echo json_encode(['reply'=>substr(trim($reply),0,2500)],JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
