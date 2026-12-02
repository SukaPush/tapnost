<?php
require_once 'config.php';
header('Content-Type: application/json');

if (!hasCookieConsent()) {
    echo json_encode(['error' => 'Куки не приняты']);
    exit;
}

// ... остальной код без изменений ...

$data = json_decode(file_get_contents('php://input'), true);
$skinId = intval($data['skin_id'] ?? 0);
$skinName = $data['skin_name'] ?? '';

if ($skinId <= 0 || empty($skinName)) {
    echo json_encode(['error' => 'Неверные данные']);
    exit;
}

// Проверяем, что скин куплен (или это стандартный)
$ownedSkins = getOwnedSkinsFromCookie();


// Устанавливаем активный скин
setActiveSkinToCookie($skinName);

echo json_encode([
    'success' => true,
    'skin' => $skinName
]);
?>