<?php
// Abdulaziz Bukhari - 2338742
declare(strict_types=1);

require __DIR__ . '/../models/Results.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function sendError(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['error' => $message], JSON_THROW_ON_ERROR);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    sendError(405, 'Use GET to request results.');
}

$code = $_GET['code'] ?? '';
if (!is_string($code) || !preg_match('/^[a-fA-F0-9]{8}$/D', trim($code))) {
    sendError(422, 'Enter a valid eight-character room code.');
}

try {
    $result = closedRoomResults(strtoupper(trim($code)));
} catch (PDOException $error) {
    sendError(503, 'The results database is unavailable. Try again.');
}
if ($result === null) sendError(404, 'No finalized results were found for this room.');

echo json_encode($result, JSON_THROW_ON_ERROR);
