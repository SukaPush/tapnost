<?php
require_once 'config.php';

// Получаем данные из куки
$clicks = getClicksFromCookie();
$activeSkin = getActiveSkinFromCookie();
$ownedSkins = getOwnedSkinsFromCookie();
$ownedUpgrades = getOwnedUpgradesFromCookie();

$multiplier = calculateClickMultiplier($ownedUpgrades, $pdo);
$autoClick = calculateAutoClick($ownedUpgrades, $pdo);

// УБРАЛИ автоклик при загрузке - он работает только через JavaScript

$cookieConsent = hasCookieConsent();

// Получаем скины и улучшения из БД
$skins = getAllSkins($pdo);
$upgrades = getAllUpgrades($pdo);

$ownedSkinsMap = array_flip($ownedSkins);
$ownedUpgradesMap = array_flip($ownedUpgrades);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тапность - Кликер</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Баннер куки -->
    <?php if (!$cookieConsent): ?>
    <div class="cookie-banner" id="cookie-banner">
        <div class="cookie-content">
            <div class="cookie-icon">🍪</div>
            <div class="cookie-text">
                <h3>Мы используем куки</h3>
                <p>Этот сайт использует куки для сохранения вашего прогресса.</p>
            </div>
            <div class="cookie-buttons">
                <button class="btn-cookie btn-accept" onclick="acceptCookies()">Принять</button>
                <button class="btn-cookie btn-decline" onclick="declineCookies()">Отклонить</button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="game-container">
        <!-- Шапка -->
        <header class="game-header">
            <h1>🎮 Тапность</h1>
            <div class="user-info">
                <div class="volume-control">
                    <span>🔊</span>
                    <input type="range" id="volume-slider" min="0" max="1" step="0.1" value="0.5" title="Громкость звука">
                </div>
                <span class="welcome-text">Кликер по мотивам Меллстроя</span>
            </div>
        </header>
        <!-- Статистика -->
        <div class="stats-panel">
            <div class="stat-item">
                <div class="stat-label">Клики</div>
                <div class="stat-value" id="clicks-count"><?= number_format($clicks, 0, ',', ' ') ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">За клик</div>
                <div class="stat-value">x<?= $multiplier ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Авто-клик</div>
                <div class="stat-value">+<?= $autoClick ?>/сек</div>
            </div>
        </div>
        
        <!-- Область клика -->
        <div class="click-section">
            <h2 class="section-title"> МеллСтройность</h2>
            <div class="click-area">
                <button id="click-button" class="click-button">
                    <img src="images/<?= htmlspecialchars($activeSkin) ?>.png" alt="Click" 
                         onerror="this.src='images/default.png'">
                </button>
            </div>
        </div>
        
        <!-- Магазин улучшений -->
        <section class="shop-section">
            <h2 class="section-title"> Улучшения</h2>
            <div class="items-grid">
                <?php foreach ($upgrades as $upgrade): 
                    $isPurchased = isset($ownedUpgradesMap[$upgrade['id']]);
                ?>
                    <div class="item-card <?= $isPurchased ? 'purchased' : '' ?>">
                        <div class="upgrade-icon">
                            <?php if ($upgrade['click_multiplier'] > 1): ?>
                                🎯
                            <?php else: ?>
                                ⚡
                            <?php endif; ?>
                        </div>
                        <h3><?= htmlspecialchars($upgrade['name']) ?></h3>
                        <p class="item-description"><?= htmlspecialchars($upgrade['description']) ?></p>
                        <div class="item-price"><?= number_format($upgrade['price'], 0, ',', ' ') ?> кликов</div>
                        
                        <?php if ($isPurchased): ?>
                            <button class="btn btn-purchased" disabled>✓ Куплено</button>
                        <?php else: ?>
                            <button class="btn btn-buy" onclick="buyItem('upgrade', <?= $upgrade['id'] ?>, <?= $upgrade['price'] ?>)">
                                Купить
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Магазин скинов -->
        <section class="shop-section">
            <h2 class="section-title">🎨 Скины</h2>
            <div class="items-grid">
                <?php foreach ($skins as $skin): 
                    $isPurchased = isset($ownedSkinsMap[$skin['id']]) || $skin['price'] == 0;
                    $isActive = $activeSkin == pathinfo($skin['image_file'], PATHINFO_FILENAME);
                ?>
                    <div class="item-card <?= $isActive ? 'active' : '' ?>">
                        <img src="images/<?= htmlspecialchars($skin['image_file']) ?>" 
                             alt="<?= htmlspecialchars($skin['name']) ?>"
                             onerror="this.src='images/default.png'">
                        <h3><?= htmlspecialchars($skin['name']) ?></h3>
                        <p class="item-description"><?= htmlspecialchars($skin['description']) ?></p>
                        <div class="item-price"><?= number_format($skin['price'], 0, ',', ' ') ?> кликов</div>
                        
                        <?php if ($isPurchased): ?>
                            <?php if ($isActive): ?>
                                <button class="btn btn-active" disabled>✓ Активен</button>
                            <?php else: ?>
                                <button class="btn btn-use" onclick="useSkin(<?= $skin['id'] ?>, '<?= pathinfo($skin['image_file'], PATHINFO_FILENAME) ?>')">
                                    Использовать
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-buy" onclick="buyItem('skin', <?= $skin['id'] ?>, <?= $skin['price'] ?>)">
                                Купить
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <?php if (!$cookieConsent): ?>
        <div class="warning-box">
            ⚠️ Прогресс не сохраняется! Примите куки для сохранения игры.
        </div>
        <?php endif; ?>
    </div>
    
   
        <audio id="click-sound" src="music/aa.mp3" preload="auto"></audio>
    
    <!-- СНАЧАЛА задаём данные -->
    <script>
        window.gameData = {
            clicks: <?= $clicks ?>,
            multiplier: <?= $multiplier ?>,
            autoClick: <?= $autoClick ?>,
            cookieConsent: <?= $cookieConsent ? 'true' : 'false' ?>
        };
    </script>
    <!-- ПОТОМ подключаем логику -->
    <script src="script.js"></script>
</body>
</html>

