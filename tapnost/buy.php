<?php
require_once 'config.php';
header('Content-Type: application/json');

if (!hasCookieConsent()) {
    echo json_encode(['error' => 'Куки не приняты']);
    exit;
}

// ... остальной код без изменений ...
$data = json_decode(file_get_contents('php://input'), true);
$itemType = $data['type'] ?? '';
$itemId = intval($data['id'] ?? 0);
$price = intval($data['price'] ?? 0);

if (!in_array($itemType, ['skin', 'upgrade']) || $itemId <= 0) {
    echo json_encode(['error' => 'Неверные данные']);
    exit;
}

// Получаем текущие данные из куки
$clicks = getClicksFromCookie();

// Проверяем баланс
if ($clicks < $price) {
    echo json_encode(['error' => 'Недостаточно кликов']);
    exit;
}

// Проверяем, не куплено ли уже
if ($itemType === 'skin') {
    $ownedSkins = getOwnedSkinsFromCookie();
    if (in_array($itemId, $ownedSkins)) {
        echo json_encode(['error' => 'Уже куплено']);
        exit;
    }
} else {
    $ownedUpgrades = getOwnedUpgradesFromCookie();
    if (in_array($itemId, $ownedUpgrades)) {
        echo json_encode(['error' => 'Уже куплено']);
        exit;
    }
}

// Проверяем существование предмета и правильность цены
$table = $itemType === 'skin' ? 'skins' : 'upgrades';
$stmt = $pdo->prepare("SELECT id, price FROM $table WHERE id = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item || $item['price'] != $price) {
    echo json_encode(['error' => 'Предмет не найден']);
    exit;
}

// Покупаем предмет
$newClicks = $clicks - $price;
setClicksToCookie($newClicks);

if ($itemType === 'skin') {
    $ownedSkins[] = $itemId;
    setOwnedSkinsToCookie($ownedSkins);
} else {
    $ownedUpgrades[] = $itemId;
    setUpgradesToCookie($ownedUpgrades);
}

echo json_encode([
    'success' => true,
    'clicks' => $newClicks
]);
?>