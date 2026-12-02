<?php
// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'tapnost');

// Подключение к базе данных
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// ==================== ФУНКЦИИ ДЛЯ РАБОТЫ С КУКИ ====================

// Проверка согласия на куки
function hasCookieConsent() {
    return isset($_COOKIE['cookie_consent']) && $_COOKIE['cookie_consent'] === '1';
}

// Установка согласия на куки
function setCookieConsent() {
    setcookie('cookie_consent', '1', time() + 60*60*24*365, '/');
    $_COOKIE['cookie_consent'] = '1';
}

// Получить количество кликов из куки
function getClicksFromCookie() {
    if (!hasCookieConsent()) return 0;
    if (!isset($_COOKIE['tapnost_clicks'])) return 0;
    return intval($_COOKIE['tapnost_clicks']);
}

// Сохранить количество кликов в куку
function setClicksToCookie($clicks) {
    if (!hasCookieConsent()) return false;
    $result = setcookie('tapnost_clicks', $clicks, time() + 60*60*24*365, '/');
    $_COOKIE['tapnost_clicks'] = $clicks;
    return $result;
}

// Получить активный скин из куки
function getActiveSkinFromCookie() {
    if (!hasCookieConsent()) return 'default';
    return isset($_COOKIE['tapnost_skin']) ? $_COOKIE['tapnost_skin'] : 'default';
}

// Установить активный скин в куку
function setActiveSkinToCookie($skinName) {
    if (!hasCookieConsent()) return false;
    $result = setcookie('tapnost_skin', $skinName, time() + 60*60*24*365, '/');
    $_COOKIE['tapnost_skin'] = $skinName;
    return $result;
}

// Получить купленные скины из куки (массив ID)
function getOwnedSkinsFromCookie() {
    if (!hasCookieConsent()) return [];
    if (!isset($_COOKIE['tapnost_owned_skins'])) return [];
    $data = json_decode($_COOKIE['tapnost_owned_skins'], true);
    return is_array($data) ? $data : [];
}

// Сохранить купленные скины в куку
function setOwnedSkinsToCookie($skins) {
    if (!hasCookieConsent()) return false;
    $result = setcookie('tapnost_owned_skins', json_encode($skins), time() + 60*60*24*365, '/');
    $_COOKIE['tapnost_owned_skins'] = json_encode($skins);
    return $result;
}

// Получить купленные улучшения из куки (массив ID)
function getOwnedUpgradesFromCookie() {
    if (!hasCookieConsent()) return [];
    if (!isset($_COOKIE['tapnost_owned_upgrades'])) return [];
    $data = json_decode($_COOKIE['tapnost_owned_upgrades'], true);
    return is_array($data) ? $data : [];
}

// Сохранить купленные улучшения в куку
function setUpgradesToCookie($upgrades) {
    if (!hasCookieConsent()) return false;
    $result = setcookie('tapnost_owned_upgrades', json_encode($upgrades), time() + 60*60*24*365, '/');
    $_COOKIE['tapnost_owned_upgrades'] = json_encode($upgrades);
    return $result;
}

// ==================== ФУНКЦИИ ДЛЯ РАБОТЫ С БД ====================

// Получить все скины
function getAllSkins($pdo) {
    $stmt = $pdo->query("SELECT * FROM skins ORDER BY price ASC");
    return $stmt->fetchAll();
}

// Получить все улучшения
function getAllUpgrades($pdo) {
    $stmt = $pdo->query("SELECT * FROM upgrades ORDER BY price ASC");
    return $stmt->fetchAll();
}

// Рассчитать множитель клика на основе купленных улучшений
function calculateClickMultiplier($ownedUpgrades, $pdo) {
    if (empty($ownedUpgrades)) return 1;
    $ids = array_map('intval', $ownedUpgrades);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT COALESCE(MAX(click_multiplier), 1) as multiplier FROM upgrades WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $result = $stmt->fetch();
    return $result['multiplier'] ?? 1;
}

// Рассчитать автоклик на основе купленных улучшений
function calculateAutoClick($ownedUpgrades, $pdo) {
    if (empty($ownedUpgrades)) return 0;
    $ids = array_map('intval', $ownedUpgrades);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(auto_click), 0) as auto_click FROM upgrades WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $result = $stmt->fetch();
    return $result['auto_click'] ?? 0;
}
?>