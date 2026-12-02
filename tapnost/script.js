// ==================== ГРОМКОСТЬ ЗВУКА ====================
const volumeSlider = document.getElementById('volume-slider');
const clickSound = document.getElementById('click-sound');

if (volumeSlider && clickSound) {
    clickSound.volume = volumeSlider.value;
    volumeSlider.addEventListener('input', (e) => {
        clickSound.volume = e.target.value;
    });
}

// ==================== ОБРАБОТКА КУКИ ====================
async function acceptCookies() {
    try {
        const response = await fetch('cookie_consent.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'accept' })
        });
        const data = await response.json();
        if (data.success) {
            const banner = document.getElementById('cookie-banner');
            if (banner) {
                banner.style.animation = 'slideUp 0.5s ease-out reverse';
                setTimeout(() => banner.remove(), 500);
            }
            if (window.gameData) window.gameData.cookieConsent = true;
            setTimeout(() => location.reload(), 600);
        }
    } catch (error) {
        console.error('Ошибка принятия куки:', error);
    }
}

function declineCookies() {
    const banner = document.getElementById('cookie-banner');
    if (banner) {
        banner.style.animation = 'slideUp 0.5s ease-out reverse';
        setTimeout(() => banner.remove(), 500);
    }
}

// ==================== ОБРАБОТКА КЛИКОВ ====================
const clickButton = document.getElementById('click-button');
const clicksCount = document.getElementById('clicks-count');

if (clickButton) {
    clickButton.addEventListener('click', async function(e) {
        if (window.gameData && !window.gameData.cookieConsent) {
            alert('Примите куки для сохранения прогресса!');
            return;
        }
        
        // Воспроизведение звука
        if (clickSound) {
            clickSound.currentTime = 0;
            clickSound.play().catch(err => console.warn('Ошибка воспроизведения звука:', err));
        }
        
        try {
            const response = await fetch('click.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' }
            });
            
            const data = await response.json();
            console.log('Ответ сервера (клик):', data); // ОТЛАДКА
            
            if (data.success) {
                // МГНОВЕННОЕ обновление счетчика на странице
                if (clicksCount) {
                    clicksCount.textContent = formatNumber(data.clicks);
                }
                if (window.gameData) {
                    window.gameData.clicks = data.clicks;
                }
                createClickAnimation(e, data.gained);
            } else {
                console.error('Ошибка сервера:', data.error);
                alert('Ошибка: ' + data.error);
            }
        } catch (error) {
            console.error('Ошибка сети при клике:', error);
        }
    });
}

// ==================== АНИМАЦИЯ КЛИКА ====================
function createClickAnimation(event, amount) {
    const animation = document.createElement('div');
    animation.className = 'click-animation';
    animation.textContent = '+' + amount;
    
    const rect = event.target.getBoundingClientRect();
    // Случайное смещение для красоты
    const randomX = (Math.random() - 0.5) * 40;
    const x = event.clientX - rect.left + randomX;
    const y = event.clientY - rect.top;
    
    animation.style.left = x + 'px';
    animation.style.top = y + 'px';
    
    event.target.parentElement.appendChild(animation);
    setTimeout(() => animation.remove(), 1000);
}

// ==================== ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ ====================
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
}

// ==================== ПОКУПКА ПРЕДМЕТОВ ====================
async function buyItem(type, id, price) {
    if (window.gameData && !window.gameData.cookieConsent) {
        alert('Примите куки для совершения покупок!');
        return;
    }
    
    if (!confirm('Купить за ' + formatNumber(price) + ' кликов?')) return;
    
    try {
        const response = await fetch('buy.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ type: type, id: id, price: price })
        });
        
        const data = await response.json();
        console.log('Ответ сервера (покупка):', data); // ОТЛАДКА
        
        if (data.success) {
            alert('Успешно куплено!');
            location.reload(); // Перезагрузка для обновления интерфейса
        } else {
            alert('Ошибка покупки: ' + (data.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        console.error('Ошибка сети при покупке:', error);
        alert('Ошибка соединения с сервером');
    }
}

// ==================== ИСПОЛЬЗОВАНИЕ СКИНА ====================
async function useSkin(skinId, skinName) {
    if (window.gameData && !window.gameData.cookieConsent) {
        alert('Примите куки для использования скинов!');
        return;
    }
    
    try {
        const response = await fetch('use_skin.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ skin_id: skinId, skin_name: skinName })
        });
        
        const data = await response.json();
        console.log('Ответ сервера (скин):', data); // ОТЛАДКА
        
        if (data.success) {
            alert('Скин "' + skinName + '" активирован!');
            location.reload();
        } else {
            alert('Ошибка: ' + (data.error || 'Неизвестная ошибка'));
        }
    } catch (error) {
        console.error('Ошибка сети при смене скина:', error);
        alert('Ошибка соединения с сервером');
    }
}

// ==================== АВТОКЛИК ====================
function startAutoClick() {
    // Запускаем только если есть автоклик и приняты куки
    if (!window.gameData || window.gameData.autoClick <= 0 || !window.gameData.cookieConsent) {
        return;
    }

    setInterval(async () => {
        try {
            const response = await fetch('autoclick.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' }
            });
            const data = await response.json();

            if (data.success) {
                if (clicksCount) {
                    clicksCount.textContent = formatNumber(data.clicks);
                }
                if (window.gameData) {
                    window.gameData.clicks = data.clicks;
                }
            }
        } catch (error) {
            console.error('Ошибка автоклика:', error);
        }
    }, 1000);
}

// Запускаем после полной загрузки страницы (когда gameData уже точно задан)
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startAutoClick);
} else {
    startAutoClick();
}