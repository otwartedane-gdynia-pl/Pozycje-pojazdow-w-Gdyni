<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$ch = curl_init('https://api.zdiz.gdynia.pl/pt/gdynia-vehiclePositions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 12,
    CURLOPT_HTTPHEADER => ['Accept: application/json'],
]);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($body === false || $status !== 200) {
    http_response_code(502);
    echo json_encode(['error' => 'Brak odpowiedzi z API ZDiZ.'], JSON_UNESCAPED_UNICODE);
    exit;
}
echo $body;
