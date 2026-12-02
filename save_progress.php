<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['points'])) {
    echo json_encode(['status' => 'error']);
    exit;
}

$clientPoints = (int)$data['points'];

$stmt = $pdo->prepare('SELECT points FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$serverPoints = (int)$stmt->fetchColumn();

// Принимаем только очки больше серверных: клиент их только накапливает,
// а подделка «в минус» или сброс на ноль игнорируется
if ($clientPoints > $serverPoints) {
    $stmt = $pdo->prepare('UPDATE users SET points = ? WHERE id = ?');
    $stmt->execute([$clientPoints, $_SESSION['user_id']]);
    $serverPoints = $clientPoints;
}

echo json_encode(['status' => 'ok', 'points' => $serverPoints]);
