<?php
require_once 'config.php';
header('Content-Type: application/json');

if (!hasCookieConsent()) {
    echo json_encode(['error' => 'Куки не приняты']);
    exit;
}

$clicks = getClicksFromCookie();
$ownedUpgrades = getOwnedUpgradesFromCookie();
$autoClick = calculateAutoClick($ownedUpgrades, $pdo);

// Если автоклик не куплен — ничего не прибавляем
if ($autoClick <= 0) {
    echo json_encode(['success' => true, 'clicks' => $clicks, 'gained' => 0]);
    exit;
}

$newClicks = $clicks + $autoClick;
setClicksToCookie($newClicks);

echo json_encode([
    'success' => true,
    'clicks' => $newClicks,
    'gained' => $autoClick
]);
?>