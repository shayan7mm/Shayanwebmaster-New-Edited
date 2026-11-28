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
        fadeSpeed: 0.095,  // افزایش سرعت fade out
        glowIntensity: 4,
        characterSet: 'binary',
        minSpeed: 0.3,
        maxSpeed: 1.3,
        lineHeight: 2,
        enableGlow: true,
        enableTrails: true,
        maxTrailLength: 15,  // کاهش طول دنباله برای fade سریع‌تر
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
        numbers: '0123456789',           // اصلاح شده
        binary: '1101100010101100110110001010011111011001100010001101101110001100110110001010111100100000110110001011010011011000101001111101100110000111',
        hex: '0123456789ABCDEF',
        symbols: '⛥⸸ψ ☣उ♅∑∏?マॐ∫±§∞'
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
    // کاراکترهای نئونی مستقل برای لایه بالارو
    const neonChars = [];
    // مقداردهی اولیه
    function init() {
        // لایه پایین‌رو
        for (let i = 0; i < columns; i++) {
            drops[i] = Math.random() * -height / config.fontSize;
            trails[i] = [];
            speeds[i] = Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed;
        }
        // ایجاد کاراکترهای نئونی مستقل
        neonChars.length = 0;
        const numNeonChars = Math.floor(upColumns * height / config.upLayerFontSize / 4);
        for (let i = 0; i < numNeonChars; i++) {
            neonChars.push({
                x: Math.floor(Math.random() * upColumns) * upColumnWidth,
                y: Math.random() * height,
                char: characters[Math.floor(Math.random() * characters.length)],
                speed: (Math.random() * 0.5 + 0.5) * config.upLayerSpeedMultiplier,
                opacity: 0,
                targetOpacity: Math.random(),
                phase: Math.random() * Math.PI * 2,
                pulseSpeed: 0.02 + Math.random() * 0.03,  // افزایش سرعت پالس
                glowPhase: Math.random() * Math.PI * 2,
                isFlashing: false,
                flashIntensity: 0,
                flickerTimer: Math.random() * 50,  // کاهش زمان flicker
                flickerDuration: 2 + Math.random() * 3,  // کاهش مدت flicker
                active: Math.random() > 0.3
            });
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
            // محو کردن تدریجی سریع‌تر
            ctx.fillStyle = `rgba(0, 0, 0, ${config.fadeSpeed})`;
            ctx.fillRect(0, 0, width, height);
            
            // رسم کاراکترهای نئونی مستقل
            ctx.font = `${config.upLayerFontSize}px monospace`;
            neonChars.forEach((neon) => {
                // به‌روزرسانی flicker timer
                neon.flickerTimer--;
                if (neon.flickerTimer <= 0) {
                    neon.active = !neon.active;
                    neon.flickerTimer = neon.active ? 
                        10 + Math.random() * 40 :  // کاهش زمان روشن بودن
                        neon.flickerDuration;
                    if (neon.active) {
                        neon.targetOpacity = 0.6 + Math.random() * 0.4;
                    } else {
                        neon.targetOpacity = 0;
                    }
                }
                
                // Faster opacity transition
                neon.opacity += (neon.targetOpacity - neon.opacity) * 0.25;  // افزایش سرعت تغییر
                
                // به‌روزرسانی phases
                neon.phase += neon.pulseSpeed;
                neon.glowPhase += 0.05;  // افزایش سرعت glow
                
                // محاسبه پالس نئونی
                const basePulse = (Math.sin(neon.phase) + 1) / 2;
                const glowPulse = (Math.sin(neon.glowPhase) + 1) / 2;
                
                // Random flash
                if (neon.active && Math.random() < 0.002) {
                    neon.isFlashing = true;
                    neon.flashIntensity = 1;
                }
                if (neon.isFlashing) {
                    neon.flashIntensity -= 0.05;  // flash سریع‌تر
                    if (neon.flashIntensity <= 0) {
                        neon.isFlashing = false;
                        neon.flashIntensity = 0;
                    }
                }
                
                // تغییر کاراکتر گاهی
                if (Math.random() < 0.004) {  // افزایش احتمال تغییر
                    neon.char = characters[Math.floor(Math.random() * characters.length)];
                }
                
                const finalOpacity = neon.opacity * (0.6 + basePulse * 0.4) * config.upLayerOpacity;
                
                if (finalOpacity > 0.01) {
                    // لایه اول - Outer glow
                    ctx.save();
                    ctx.globalAlpha = finalOpacity * 0.3;
                    ctx.shadowBlur = config.upLayerGlowIntensity * 2 * (1 + glowPulse * 0.5);
                    ctx.shadowColor = config.upLayerColor;
                    ctx.fillStyle = config.upLayerColor;
                    ctx.fillText(neon.char, neon.x, neon.y);
                    
                    // لایه دوم - Mid glow
                    ctx.globalAlpha = finalOpacity * 0.5;
                    ctx.shadowBlur = config.upLayerGlowIntensity * (1 + basePulse * 0.3);
                    ctx.shadowColor = '#00ffff';
                    ctx.fillStyle = '#00ffff';
                    ctx.fillText(neon.char, neon.x, neon.y);
                    
                    // لایه سوم - Core
                    ctx.globalAlpha = finalOpacity;
                    ctx.shadowBlur = config.upLayerGlowIntensity * 0.5;
                    const rgb = hexToRgb(config.upLayerColor);
                    ctx.fillStyle = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 1)`;
                    ctx.fillText(neon.char, neon.x, neon.y);
                    
                    // Flash effect
                    if (neon.flashIntensity > 0) {
                        ctx.globalAlpha = neon.flashIntensity * 0.8;
                        ctx.shadowBlur = config.upLayerGlowIntensity * 3;
                        ctx.shadowColor = '#ffffff';
                        ctx.fillStyle = '#ffffff';
                        ctx.fillText(neon.char, neon.x, neon.y);
                    }
                    
                    ctx.restore();
                }
                
                // حرکت به بالا
                neon.y -= neon.speed;
                
                // ریست موقعیت
                if (neon.y < -50) {
                    neon.y = height + 50;
                    neon.x = Math.floor(Math.random() * upColumns) * upColumnWidth;
                    neon.char = characters[Math.floor(Math.random() * characters.length)];
                    neon.speed = (Math.random() * 0.5 + 0.5) * config.upLayerSpeedMultiplier;
                    neon.flickerTimer = Math.random() * 50;
                    neon.flickerDuration = 2 + Math.random() * 3;
                    neon.active = Math.random() > 0.3;
                    neon.targetOpacity = neon.active ? Math.random() : 0;
                }
            });
            
            ctx.shadowBlur = 0;
            ctx.globalAlpha = 1;
            
            // رسم لایه پایین‌رو (از بالا به پایین)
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
                        const fadeMultiplier = Math.pow(opacity, 1.5);  // fade سریع‌تر برای دنباله
                        if (index === trails[i].length - 1) {
                            // کاراکتر جلویی (روشن)
                            if (config.enableGlow) {
                                ctx.shadowBlur = config.glowIntensity;
                                ctx.shadowColor = config.matrixColor;
                            }
                            ctx.fillStyle = `rgba(255, 255, 255, ${fadeMultiplier})`;
                        } else {
                            // دنباله
                            ctx.shadowBlur = 0;
                            const rgb = hexToRgb(config.matrixColor);
                            ctx.fillStyle = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${fadeMultiplier * 0.5})`;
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
        // بازسازی کاراکترهای نئونی
        init();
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