<?php
require_once 'config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

if ($action === 'accept') {
    setCookieConsent();
    echo json_encode(['success' => true, 'message' => 'Куки приняты']);
} elseif ($action === 'decline') {
    // При отказе просто не сохраняем ничего
    echo json_encode(['success' => true, 'message' => 'Куки отклонены']);
} else {
    echo json_encode(['error' => 'Неверное действие']);
}
?>