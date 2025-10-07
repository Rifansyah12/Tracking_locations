<?php
require __DIR__ . '/../src/db.php';
header('Content-Type: text/plain; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data || !isset($data['token'])) {
    http_response_code(400);
    echo "Bad request";
    exit;
}

$token = $data['token'];
$ip = $_SERVER['REMOTE_ADDR'];
$lat = $lng = null;
$accuracy = null;

if (isset($data['latitude']) && isset($data['longitude'])) {
    $lat = (float)$data['latitude'];
    $lng = (float)$data['longitude'];
}
if (isset($data['accuracy'])) $accuracy = (float)$data['accuracy'];

$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

$stmt = $pdo->prepare("INSERT INTO tracking_events (token, latitude, longitude, ip, user_agent, accuracy) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$token, $lat, $lng, $ip, $user_agent, $accuracy]);

echo "OK";
