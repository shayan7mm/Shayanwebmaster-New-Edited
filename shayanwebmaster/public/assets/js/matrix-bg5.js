/*==============================================
  NeonMatrix Pro - Matrix Background
 * Version: 1.0.0.4
==============================================*/
const MatrixBackground = (() => {
    'use strict';

    const config = {
        matrixColor: '#00ffff',
        fontSize: 16,
        columnSpacing: 16,
        fadeSpeed: 0.095,
        glowIntensity: 4,
        characterSet: 'mixed',
        minSpeed: 0.3,
        maxSpeed: 1.3,
        lineHeight: 2,
        enableGlow: true,
        enableTrails: true,
        maxTrailLength: 15,
        upLayerColor: '#0fffff',
        upLayerFontSize: 17,
        upLayerOpacity: 0.8,
        upLayerGlowIntensity: 22,
        upLayerSpeedMultiplier: 1,
        upLayerColumnSpacing: 48,

        // ذرات صعودی سایبرپانک — از پایین به بالا
        enableParticles: true,
        particleCount: 20,
        particleMinSize: 0.5,
        particleMaxSize: 2,
        particleSpeedMin: 4,
        particleSpeedMax: 10.8,
        particleOpacity: 0.8,
        particleGlowIntensity: 30,
        // رنگ‌های نئونی سایبرپانک
        particleColors: ['#00ffff', '#ff2fe3e0', '#00ffc8ff', '#39ff14', '#00ff40ff', '#00ff88']
    };

    const canvas = document.getElementById('matrix-bg');
    if (!canvas) return null;

    const ctx = canvas.getContext('2d', { alpha: true });
    let width = canvas.width = window.innerWidth;
    let height = canvas.height = window.innerHeight;

    const charSets = {
        mixed: 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン⛧⛥⸸ψABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%^&*.<>?',
        japanese: 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン',
        numbers: '0123456789',
        binary: '1101100010101100110110001010011111011001100010001101101110001100110110001010111100100000110110001011010011011000101001111101100110000111',
        hex: '0123456789ABCDEF',
        symbols: '⛥⸸ψ ☣उ♅∑∏?マॐ∫±§∞'
    };

    let characters = charSets[config.characterSet] || charSets.numbers;

    const columnWidth = config.fontSize + config.columnSpacing;
    const upColumnWidth = config.upLayerFontSize + config.upLayerColumnSpacing;
    let columns = Math.floor(width / columnWidth);
    let upColumns = Math.floor(width / upColumnWidth);

    const drops = [];
    const trails = [];
    const speeds = [];
    const neonChars = [];
    const particles = []; // ذرات صعودی

    function init() {
        columns = Math.floor(width / columnWidth);
        upColumns = Math.floor(width / upColumnWidth);

        // لایه اصلی
        drops.length = trails.length = speeds.length = columns;
        for (let i = 0; i < columns; i++) {
            drops[i] ??= Math.random() * -height / config.fontSize;
            trails[i] ??= [];
            speeds[i] ??= Math.random() * (config.maxSpeed - config.minSpeed) + config.minSpeed;
        }

        // لایه نئون
        neonChars.length = 0;
        const numNeonChars = Math.max(8, Math.floor(upColumns * height / config.upLayerFontSize / 4));
        for (let i = 0; i < numNeonChars; i++) {
            neonChars.push({
                x: Math.floor(Math.random() * upColumns) * upColumnWidth,
                y: Math.random() * height,
                char: characters[Math.floor(Math.random() * characters.length)],
                speed: (Math.random() * 0.5 + 0.5) * config.upLayerSpeedMultiplier,
                opacity: 0,
                targetOpacity: Math.random(),
                phase: Math.random() * Math.PI * 2,
                pulseSpeed: 0.02 + Math.random() * 0.03,
                active: Math.random() > 0.3
            });
        }

        // ذرات صعودی سایبرپانک — از پایین به بالا
        particles.length = 0;
        if (config.enableParticles) {
            for (let i = 0; i < config.particleCount; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: height + 20 + Math.random() * 100, // شروع از زیر صفحه
                    size: config.particleMinSize + Math.random() * (config.particleMaxSize - config.particleMinSize),
                    speed: config.particleSpeedMin + Math.random() * (config.particleSpeedMax - config.particleSpeedMin),
                    color: config.particleColors[Math.floor(Math.random() * config.particleColors.length)],
                    opacity: config.particleOpacity * (0.6 + Math.random() * 0.4),
                    pulsePhase: Math.random() * Math.PI * 2,
                    pulseSpeed: 0.02 + Math.random() * 0.04,
                    trail: [] // دنباله کوتاه برای حس حرکت
                });
            }
        }
    }

    init();

    function hexToRgb(hex) {
        const cleanHex = hex.replace(/^#/, '');
        const fullHex = cleanHex.length === 3 ? cleanHex.replace(/(.)/g, '$1$1') : cleanHex;
        if (!/^([a-f\d]{6})$/i.test(fullHex)) return { r: 0, g: 255, b: 255 };
        const bigint = parseInt(fullHex, 16);
        return {
            r: (bigint >> 16) & 255,
            g: (bigint >> 8) & 255,
            b: bigint & 255
        };
    }

    let lastFrameTime = 0;
    const targetFPS = 30;
    const frameDelay = 1000 / targetFPS;

    function draw(currentTime) {
        if (!lastFrameTime) lastFrameTime = currentTime;
        const elapsed = currentTime - lastFrameTime;

        if (elapsed > frameDelay) {
            ctx.fillStyle = `rgba(0, 0, 0, ${config.fadeSpeed})`;
            ctx.fillRect(0, 0, width, height);

            // لایه نئون )
            ctx.font = `${config.upLayerFontSize}px monospace`;
            neonChars.forEach(neon => {
                if (--neon.flickerTimer <= 0) {
                    neon.active = !neon.active;
                    neon.flickerTimer = neon.active ? 10 + Math.random() * 40 : 3 + Math.random() * 4;
                    neon.targetOpacity = neon.active ? 0.6 + Math.random() * 0.4 : 0;
                }
                neon.opacity += (neon.targetOpacity - neon.opacity) * 0.25;
                neon.phase += neon.pulseSpeed;

                const pulse = (Math.sin(neon.phase) + 1) / 2;
                const finalOpacity = neon.opacity * (0.6 + pulse * 0.4) * config.upLayerOpacity;

                if (finalOpacity > 0.01) {
                    ctx.save();
                    ctx.globalAlpha = finalOpacity;
                    ctx.shadowBlur = config.upLayerGlowIntensity * (1 + pulse);
                    ctx.shadowColor = config.upLayerColor;
                    ctx.fillStyle = config.upLayerColor;
                    ctx.fillText(neon.char, neon.x, neon.y);
                    ctx.restore();
                }

                neon.y -= neon.speed;
                if (neon.y < -50) {
                    neon.y = height + 50;
                    neon.x = Math.floor(Math.random() * upColumns) * upColumnWidth;
                    neon.char = characters[Math.floor(Math.random() * characters.length)];
                }
            });

            // لایه اصلی Matrix Rain
            ctx.font = `${config.fontSize}px monospace`;
            for (let i = 0; i < columns; i++) {
                const x = i * columnWidth;
                const y = drops[i] * config.fontSize * config.lineHeight;

                if (config.enableTrails) {
                    const point = { x, y, char: characters[Math.floor(Math.random() * characters.length)] };
                    trails[i].push(point);
                    if (trails[i].length > config.maxTrailLength) trails[i].shift();

                    trails[i].forEach((p, idx) => {
                        const opacity = (idx + 1) / trails[i].length;
                        const fade = Math.pow(opacity, 1.5);
                        if (idx === trails[i].length - 1) {
                            ctx.shadowBlur = config.enableGlow ? config.glowIntensity : 0;
                            ctx.shadowColor = config.matrixColor;
                            ctx.fillStyle = `rgba(255, 255, 255, ${fade})`;
                        } else {
                            ctx.shadowBlur = 0;
                            const rgb = hexToRgb(config.matrixColor);
                            ctx.fillStyle = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${fade * 0.5})`;
                        }
                        ctx.fillText(p.char, p.x, p.y);
                    });
                }

                drops[i] += speeds[i];
                if (drops[i] * config.fontSize > height + 50 && Math.random() > 0.975) {
                    drops[i] = Math.random() * -height / config.fontSize;
                    trails[i] = [];
                }
            }

            // ذرات صعودی سایبرپانک — از پایین به بالا
            if (config.enableParticles) {
                particles.forEach(p => {
                    // حرکت به سمت بالا
                    p.y -= p.speed;
                    p.pulsePhase += p.pulseSpeed;

                    // دنباله کوتاه (Trail)
                    p.trail.push({ x: p.x, y: p.y + p.size });
                    if (p.trail.length > 8) p.trail.shift();

                    // بازگشت از بالا به پایین
                    if (p.y < -50) {
                        p.y = height + 50 + Math.random() * 100;
                        p.x = Math.random() * width;
                        p.color = config.particleColors[Math.floor(Math.random() * config.particleColors.length)];
                        p.trail = [];
                    }

                    const pulse = (Math.sin(p.pulsePhase) + 1) / 2;
                    const size = p.size * (1 + pulse * 0.6);

                    // دنباله
                    p.trail.forEach((t, i) => {
                        const trailOpacity = (i / p.trail.length) * p.opacity * 0.4;
                        ctx.save();
                        ctx.globalAlpha = trailOpacity;
                        ctx.fillStyle = p.color;
                        ctx.beginPath();
                        ctx.arc(t.x, t.y, size * 0.6, 0, Math.PI * 2);
                        ctx.fill();
                        ctx.restore();
                    });

                    // ذره اصلی با گلو نئونی
                    ctx.save();
                    ctx.globalAlpha = p.opacity * (0.8 + pulse * 0.2);
                    ctx.shadowBlur = config.particleGlowIntensity * (1 + pulse);
                    ctx.shadowColor = p.color;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, size, 0, Math.PI * 2);
                    ctx.fill();

                    // هسته سفید درخشان
                    ctx.globalAlpha = p.opacity * 0.7;
                    ctx.shadowBlur = config.particleGlowIntensity * 0.5;
                    ctx.fillStyle = '#ffffff';
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, size * 0.35, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                });
            }

            lastFrameTime = currentTime - (elapsed % frameDelay);
        }

        requestAnimationFrame(draw);
    }

    let resizeTimer;
    function handleResize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        init();
    }
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(handleResize, 200);
    });

    function updateTheme() {
        const isLight = document.documentElement.getAttribute('data-theme') === 'light';
        canvas.style.opacity = isLight ? '0.08' : '0.20';
    }
    const observer = new MutationObserver(updateTheme);
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    updateTheme();

    return {
        init: () => requestAnimationFrame(draw),
        updateConfig: (newCfg) => {
            Object.assign(config, newCfg);
            characters = charSets[config.characterSet] || charSets.numbers;
            init();
        },
        pause: () => canvas.style.display = 'none',
        resume: () => canvas.style.display = 'block',
        toggleParticles: (state) => config.enableParticles = state !== undefined ? state : !config.enableParticles
    };
})();

window.addEventListener('load', () => {
    if (MatrixBackground) MatrixBackground.init();
});