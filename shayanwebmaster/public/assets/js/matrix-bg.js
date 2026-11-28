/*==============================================
  NeonMatrix Pro - Matrix Background
 * Version: 1.0.0.4
==============================================*/

const MatrixBackground = (() => {
    'use strict';

    // تنظیمات
    const config = {
        matrixColor: '#0fff73ff',
        fontSize: 16,
        columnSpacing: 16,
        fadeSpeed: 0.045,
        glowIntensity: 4,
        characterSet: 'mixed',
        minSpeed: 0.3,
        maxSpeed: 1.3,
        lineHeight: 1.2,
        enableGlow: true,
        enableTrails: true,
        maxTrailLength: 20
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
        numbers: '1001',
        hex: 'ABCDEF0123456789',
        symbols: '⛥⸸ψ ☣0उ♅∑∏?マॐ∫'
    };

    const characters = charSets[config.characterSet];
    const columnWidth = config.fontSize + config.columnSpacing;
    let columns = Math.floor(width / columnWidth);

    // آرایه‌های داده
    const drops = [];
    const trails = [];
    const speeds = [];

    // مقداردهی اولیه
    function init() {
        for (let i = 0; i < columns; i++) {
            drops[i] = Math.random() * -height / config.fontSize;
            trails[i] = [];
            speeds[i] = Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed;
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

            ctx.font = `${config.fontSize}px monospace`;

            // محدود کردن تعداد ستون‌ها برای بهبود عملکرد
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

        // ریست کردن آرایه‌ها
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
            config.matrixColor = '#0ee953ff'; // آبی روشن
            canvas.style.opacity = '0.09';
        } else {
            config.matrixColor = '#00ffff'; // سبز آبی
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