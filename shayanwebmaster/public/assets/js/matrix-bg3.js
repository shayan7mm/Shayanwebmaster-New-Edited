/*==============================================
  NeonMatrix Pro - Matrix Background
 * Version: 1.0.0.4
==============================================*/
const MatrixBackground = (() => {
    'use strict';
    // تنظیمات
    const config = {
        matrixColor: '#00ffff',
        fontSize: 16,
        columnSpacing: 16,
        fadeSpeed: 0.045,
        glowIntensity: 4,
        characterSet: 'numbers',
        minSpeed: 0.3,
        maxSpeed: 1.3,
        lineHeight: 2,
        enableGlow: true,
        enableTrails: true,
        maxTrailLength: 20,
        // تنظیمات لایه معکوس
        upLayerColor: '#0fffff',
        upLayerFontSize: 17,
        upLayerOpacity: 0.8,
        upLayerGlowIntensity: 22,
        upLayerSpeedMultiplier: 1,
        upLayerFlashChance: 0.02,
        upLayerColumnSpacing: 48
    };
    const canvas = document.getElementById('matrix-bg');
    if (!canvas) return;
    const ctx = canvas.getContext('2d', { alpha: true });
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;
    // مجموعه کاراکترها
    const charSets = {
        mixed: 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン⛧⛥⸸ψABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%^&*.<>?',
        japanese: 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン',
        numbers: '1101100010101100110110001010011111011001100010001101101110001100110110001010111100100000110110001011010011011000101001111101100110000111',
        hex: 'ABCDEF0123456789',
        symbols: '⛥⸸ψ ☣0उ♅∑∏?マॐ∫'
    };
    const characters = charSets[config.characterSet];
    const columnWidth = config.fontSize + config.columnSpacing;
    const upColumnWidth = config.upLayerFontSize + config.upLayerColumnSpacing;
    let columns = Math.floor(width / columnWidth);
    let upColumns = Math.floor(width / upColumnWidth);
    // آرایه‌های داده برای لایه پایین‌رو
    const drops = [];
    const trails = [];
    const speeds = [];
    // آرایه‌های داده برای لایه بالارو
    const dropsUp = [];
    const speedsUp = [];
    const flashStates = [];
    const charVisibility = [];
    // مقداردهی اولیه
    function init() {
        // لایه پایین‌رو
        for (let i = 0; i < columns; i++) {
            drops[i] = Math.random() * -height / config.fontSize;
            trails[i] = [];
            speeds[i] = Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed;
        }
        // لایه بالارو
        for (let i = 0; i < upColumns; i++) {
            dropsUp[i] = height / config.upLayerFontSize + Math.random() * height / config.upLayerFontSize;
            speedsUp[i] = (Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed) * config.upLayerSpeedMultiplier;
            flashStates[i] = 0;
            charVisibility[i] = Math.random() > 0.5;
        }
    }
    init();
    // تابع رسم
    let lastFrameTime = 0;
    const targetFPS = 30;
    const frameDelay = 1000 / targetFPS;
    function draw(currentTime) {
        if (!lastFrameTime) lastFrameTime = currentTime;
        const elapsed = currentTime - lastFrameTime;
        if (elapsed > frameDelay) {
            // محو کردن تدریجی
            ctx.fillStyle = `rgba(0, 0, 0, ${config.fadeSpeed})`;
            ctx.fillRect(0, 0, width, height);
            
            // رسم لایه بالارو (از پایین به بالا) - ابتدا رسم می‌شود تا در پس‌زمینه باشد
            ctx.font = `${config.upLayerFontSize}px monospace`;
            ctx.globalAlpha = config.upLayerOpacity;
            const visibleUpColumns = Math.min(upColumns, 30);
            for (let i = 0; i < visibleUpColumns; i++) {
                // تغییر وضعیت visibility به صورت رندوم
                if (Math.random() < 0.03) {
                    charVisibility[i] = !charVisibility[i];
                }
                
                if (charVisibility[i]) {
                    const char = characters[Math.floor(Math.random() * characters.length)];
                    const x = i * upColumnWidth;
                    const y = dropsUp[i] * config.upLayerFontSize * config.lineHeight;
                    
                    // بررسی flash state
                    if (Math.random() < config.upLayerFlashChance) {
                        flashStates[i] = 1;
                    }
                    
                    if (flashStates[i] > 0) {
                        // Flash effect
                        ctx.shadowBlur = config.upLayerGlowIntensity * 2;
                        ctx.shadowColor = '#ffffff';
                        ctx.fillStyle = `rgba(255, 255, 255, ${flashStates[i]})`;
                        ctx.fillText(char, x, y);
                        flashStates[i] -= 0.15;
                    } else {
                        // رسم عادی با glow
                        ctx.shadowBlur = config.upLayerGlowIntensity;
                        ctx.shadowColor = config.upLayerColor;
                        const rgb = hexToRgb(config.upLayerColor);
                        const pulse = Math.sin(Date.now() * 0.001 + i) * 0.3 + 0.7;
                        ctx.fillStyle = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${pulse})`;
                        ctx.fillText(char, x, y);
                    }
                }
                
                // به‌روزرسانی موقعیت (حرکت به بالا)
                dropsUp[i] -= speedsUp[i];
                
                // ریست کردن وقتی به بالا می‌رسد
                if (dropsUp[i] * config.upLayerFontSize < -50) {
                    dropsUp[i] = height / config.upLayerFontSize + Math.random() * 20;
                    speedsUp[i] = (Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed) * config.upLayerSpeedMultiplier;
                    flashStates[i] = 0;
                }
            }
            ctx.shadowBlur = 0;
            ctx.globalAlpha = 1;
            
            // رسم لایه پایین‌رو (از بالا به پایین) - روی لایه بالارو رسم می‌شود
            ctx.font = `${config.fontSize}px monospace`;
            const visibleColumns = Math.min(columns, 60);
            for (let i = 0; i < visibleColumns; i++) {
                const char = characters[Math.floor(Math.random() * characters.length)];
                const x = i * columnWidth;
                const y = drops[i] * config.fontSize * config.lineHeight;
                
                // مدیریت دنباله
                if (config.enableTrails) {
                    if (trails[i].length > config.maxTrailLength) {
                        trails[i].shift();
                    }
                    trails[i].push({ x, y, char });
                    // رسم دنباله
                    trails[i].forEach((point, index) => {
                        const opacity = (index + 1) / trails[i].length;
                        if (index === trails[i].length - 1) {
                            // کاراکتر جلویی (روشن)
                            if (config.enableGlow) {
                                ctx.shadowBlur = config.glowIntensity;
                                ctx.shadowColor = config.matrixColor;
                            }
                            ctx.fillStyle = `rgba(255, 255, 255, ${opacity})`;
                        } else {
                            // دنباله
                            ctx.shadowBlur = 0;
                            const rgb = hexToRgb(config.matrixColor);
                            ctx.fillStyle = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${opacity * 0.6})`;
                        }
                        ctx.fillText(point.char, point.x, point.y);
                    });
                    ctx.shadowBlur = 0;
                } else {
                    // رسم ساده بدون دنباله
                    ctx.fillStyle = config.matrixColor;
                    ctx.fillText(char, x, y);
                }
                // به‌روزرسانی موقعیت
                drops[i] += speeds[i];
                // ریست کردن وقتی به پایین می‌رسد
                if (drops[i] * config.fontSize > height && Math.random() > 0.975) {
                    drops[i] = Math.random() * -height / config.fontSize;
                    trails[i] = [];
                    speeds[i] = Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed;
                }
            }
            lastFrameTime = currentTime - (elapsed % frameDelay);
        }
        requestAnimationFrame(draw);
    }
    // تبدیل Hex به RGB
    function hexToRgb(hex) {
        const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(
            hex.replace(/^#?([a-f\d])([a-f\d])([a-f\d])$/i, (m, r, g, b) => r + r + g + g + b + b)
        );
        return result ? {
            r: parseInt(result[1], 16),
            g: parseInt(result[2], 16),
            b: parseInt(result[3], 16)
        } : { r: 0, g: 255, b: 255 };
    }
    // مدیریت تغییر سایز
    function handleResize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        columns = Math.floor(width / columnWidth);
        upColumns = Math.floor(width / upColumnWidth);
        // ریست کردن آرایه‌های لایه پایین‌رو
        drops.length = columns;
        trails.length = columns;
        speeds.length = columns;
        for (let i = 0; i < columns; i++) {
            if (drops[i] === undefined) {
                drops[i] = Math.random() * -height / config.fontSize;
                trails[i] = [];
                speeds[i] = Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed;
            }
        }
        // ریست کردن آرایه‌های لایه بالارو
        dropsUp.length = upColumns;
        speedsUp.length = upColumns;
        flashStates.length = upColumns;
        charVisibility.length = upColumns;
        for (let i = 0; i < upColumns; i++) {
            if (dropsUp[i] === undefined) {
                dropsUp[i] = height / config.upLayerFontSize + Math.random() * height / config.upLayerFontSize;
                speedsUp[i] = (Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed) * config.upLayerSpeedMultiplier;
                flashStates[i] = 0;
                charVisibility[i] = Math.random() > 0.5;
            }
        }
    }
    // Debounced resize handler
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(handleResize, 250);
    });
    // تشخیص تم و تغییر رنگ
    function updateMatrixColor() {
        const theme = document.documentElement.getAttribute('data-theme');
        if (theme === 'light') {
            config.matrixColor = '#00ffff';
            config.upLayerColor = '#39ff14';
            canvas.style.opacity = '0.09';
        } else {
            config.matrixColor = '#00ffff';
            config.upLayerColor = '#39ff14';
            canvas.style.opacity = '0.15';
        }
    }
    // مانیتور کردن تغییر تم
    const observer = new MutationObserver(updateMatrixColor);
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });
    updateMatrixColor();
    // API عمومی
    return {
        init: () => {
            requestAnimationFrame(draw);
        },
        updateConfig: (newConfig) => {
            Object.assign(config, newConfig);
        },
        pause: () => {
            canvas.style.display = 'none';
        },
        resume: () => {
            canvas.style.display = 'block';
        }
    };
})();
// شروع انیمیشن
if (typeof MatrixBackground !== 'undefined') {
    window.addEventListener('load', () => {
        MatrixBackground.init();
    });
}