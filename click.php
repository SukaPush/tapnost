<?php
require_once 'config.php';

header('Content-Type: application/json');

// Проверяем согласие на куки
if (!hasCookieConsent()) {
    echo json_encode(['error' => 'Куки не приняты']);
    exit;
}

// Получаем текущие клики из куки
$clicks = getClicksFromCookie();
$ownedUpgrades = getOwnedUpgradesFromCookie();

// Рассчитываем множитель
$multiplier = calculateClickMultiplier($ownedUpgrades, $pdo);

// Увеличиваем клики
$newClicks = $clicks + $multiplier;

// Сохраняем в куку
setClicksToCookie($newClicks);

// Возвращаем результат
echo json_encode([
    'success' => true,
    'clicks' => $newClicks,
    'gained' => $multiplier
]);
?>