/*==============================================
  NeonMatrix Pro - Main JavaScript
 * Version: 1.0.0.4
==============================================*/

// تابع کمکی برای چک موبایل (عرض کمتر از 768px)
function isMobile() {
    return window.innerWidth < 768;
}

// Matrix Rain Effect - فقط در دسکتاپ فعال شود
const canvas = document.getElementById('matrix');
const ctx = canvas.getContext('2d');

let matrixInterval = null; // برای کنترل interval

function initMatrix() {
    if (isMobile()) return; // غیرفعال در موبایل

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const chars = 'ネオマトリクスABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    const fontSize = 14;
    const columns = canvas.width / fontSize;
    const drops = Array(Math.floor(columns)).fill(1);

    function drawMatrix() {
        ctx.fillStyle = 'rgba(10, 10, 15, 0.05)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        ctx.fillStyle = '#00ff88';
        ctx.font = fontSize + 'px monospace';

        for (let i = 0; i < drops.length; i++) {
            const char = chars[Math.floor(Math.random() * chars.length)];
            ctx.fillText(char, i * fontSize, drops[i] * fontSize);
            
            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            drops[i]++;
        }
    }

    matrixInterval = setInterval(drawMatrix, 50); // فریم ریت 50ms (کاهش برای عملکرد بهتر)
}

// راه‌اندازی اولیه
initMatrix();

// Resize handler - دوباره initMatrix را چک کن
window.addEventListener('resize', () => {
    if (matrixInterval) clearInterval(matrixInterval); // متوقف کردن قبلی
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    initMatrix(); // دوباره چک موبایل
});

// Mobile Menu Toggle - بدون تغییر، خوب است
const mobileToggle = document.getElementById('mobileToggle');
const navLinks = document.getElementById('navLinks');

mobileToggle.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});

// Scroll Animations - در موبایل ساده‌تر کن (offset کمتر برای سریع‌تر نشان دادن)
const scrollElements = document.querySelectorAll('.scroll-animate');

const elementInView = (el, offset = isMobile() ? 50 : 100) => { // offset کمتر در موبایل
    const elementTop = el.getBoundingClientRect().top;
    return elementTop <= (window.innerHeight || document.documentElement.clientHeight) - offset;
};

const displayScrollElement = (element) => {
    element.classList.add('visible');
};

const handleScrollAnimation = () => {
    scrollElements.forEach((el) => {
        if (elementInView(el)) {
            displayScrollElement(el);
        }
    });
};

window.addEventListener('scroll', handleScrollAnimation);
handleScrollAnimation(); // Initial check

// Scroll to Top Button - بدون تغییر
const scrollTop = document.getElementById('scrollTop');

window.addEventListener('scroll', () => {
    if (window.scrollY > 500) {
        scrollTop.classList.add('visible');
    } else {
        scrollTop.classList.remove('visible');
    }
});

scrollTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Smooth Scroll for Navigation Links - بدون تغییر
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            navLinks.classList.remove('active');
        }
    });
});

// Header background on scroll - بدون تغییر
const header = document.querySelector('.header');
window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        header.style.background = 'rgba(10, 10, 15, 0.95)';
    } else {
        header.style.background = 'rgba(10, 10, 15, 0.8)';
    }
});

// Parallax effect for orbs - غیرفعال در موبایل (چون mousemove در تاچ کار نمی‌کند)
if (!isMobile()) {
    window.addEventListener('mousemove', (e) => {
        const orbs = document.querySelectorAll('.orb');
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;

        orbs.forEach((orb, index) => {
            const speed = (index + 1) * 20;
            orb.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
        });
    });
}

// Typing effect for hero - در موبایل ساده‌تر کن یا غیرفعال (برای جلوگیری از لگ)
const heroTitle = document.querySelector('.hero h1 span');
if (heroTitle && !isMobile()) { // فقط در دسکتاپ
    const originalText = heroTitle.textContent;
    heroTitle.textContent = ''; 
    let charIndex = 0;
    function type() {
        heroTitle.textContent += originalText[charIndex];
        charIndex++;
        if (charIndex < originalText.length) {
            setTimeout(type, 100);
        }
    }
    setTimeout(type, 500);
} else if (heroTitle) {
    // در موبایل مستقیم متن را نشان بده
    heroTitle.textContent = heroTitle.textContent; 
}

// Add counter animation for stats - فرض می‌کنم این برای stats است، اما در HTML استفاده نشده. اگر استفاده می‌شود، در موبایل ساده کن
const animateValue = (obj, start, end, duration) => {
    if (isMobile()) {
        obj.innerHTML = end + (obj.dataset.suffix || ''); // مستقیم نشان بده بدون انیمیشن
        return;
    }
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        obj.innerHTML = value + (obj.dataset.suffix || '');
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
};