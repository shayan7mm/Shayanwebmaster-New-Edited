/*==============================================
 *  NeonMatrix Pro - Multi-Purpose HTML Template with Matrix Effect
 * Version: 1.0.0.4
==============================================*/
        /* ============================================
   NEURAL AI PLAYGROUND - JAVASCRIPT
   ============================================ */

// ========== DOM Ready ==========
document.addEventListener('DOMContentLoaded', function() {
    initPreloader();
    initMatrixRain();
    initParticles();
    initNavbar();
    initTabs();
    initChat();
    initTypingEffect();
    initCountUp();
    initScrollAnimations();
});

// ========== Preloader ==========
function initPreloader() {
    const preloader = document.getElementById('preloader');
    
    window.addEventListener('load', function() {
        setTimeout(() => {
            preloader.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 2500);
    });
}

// ========== Matrix Rain Background ==========
function initMatrixRain() {
    const canvas = document.getElementById('matrixCanvas');
    if (!canvas) return; // اطمینان از وجود المان
    const ctx = canvas.getContext('2d');
    
    // Set canvas size
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    
    // Matrix characters (شامل کاراکترهای فارسی و انگلیسی)
    const chars = 'ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهی0123456789@#$%^&*()NEURAL';
    const charArray = chars.split('');
    
    const fontSize = 14;
    const columns = canvas.width / fontSize;
    
    // Drops array
    const drops = [];
    for (let i = 0; i < columns; i++) {
        // شروع شدن از بالای صفحه با یک فاصله تصادفی منفی
        drops[i] = Math.random() * -50; 
    }
    
    // Draw function
    function draw() {
        // Semi-transparent background for trail effect
        ctx.fillStyle = 'rgba(10, 10, 15, 0.05)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Cyan color for characters
        ctx.fillStyle = '#00ffff';
        ctx.font = fontSize + 'px monospace';
        
        for (let i = 0; i < drops.length; i++) {
            // Random character
            const char = charArray[Math.floor(Math.random() * charArray.length)];
            
            // Draw character
            ctx.fillText(char, i * fontSize, drops[i] * fontSize);
            
            // Reset drop to top with random delay
            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            
            // سرعت حرکت
            drops[i] += 0.8; 
        }
    }
    
    // Animation loop
    setInterval(draw, 50);
}

// ========== Floating Particles ==========
function initParticles() {
    const container = document.getElementById('particles');
    if (!container) return;
    const particleCount = 50;
    
    for (let i = 0; i < particleCount; i++) {
        createParticle(container);
    }
}

function createParticle(container) {
    const particle = document.createElement('div');
    particle.className = 'particle';
    
    // Random position
    particle.style.left = Math.random() * 100 + '%';
    
    // Random size
    const size = Math.random() * 4 + 2;
    particle.style.width = size + 'px';
    particle.style.height = size + 'px';
    
    // Random animation duration
    particle.style.animationDuration = (Math.random() * 20 + 10) + 's';
    
    // Random delay
    particle.style.animationDelay = Math.random() * 20 + 's';
    
    // Random color (cyan or magenta)
    particle.style.background = Math.random() > 0.5 ? '#00ffff' : '#ff00ff';
    
    container.appendChild(particle);
}

// ========== Navbar ==========
function initNavbar() {
    const navbar = document.getElementById('navbar');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (!navbar || !navToggle || !navMenu) return;

    // Scroll effect
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Mobile toggle
    navToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        navToggle.classList.toggle('active');
    });
    
    // Close menu on link click
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            navMenu.classList.remove('active');
            navToggle.classList.remove('active');
        });
    });
}

// ========== Tab Switching ==========
function initTabs() {
    const tabs = document.querySelectorAll('.tab-card');
    const panels = document.querySelectorAll('.interface-panel');
    
    if (tabs.length === 0) return;

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetId = this.getAttribute('data-tab');
            
            // Remove active class from all tabs
            tabs.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Hide all panels
            panels.forEach(panel => panel.classList.remove('active'));
            
            // Show target panel
            const targetPanel = document.getElementById(`panel-${targetId}`);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
            
            // Add ripple effect
            createRipple(this);
        });
    });
}

function createRipple(element) {
    const ripple = document.createElement('div');
    ripple.style.cssText = `
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(0, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: rippleEffect 0.6s ease-out forwards;
        pointer-events: none;
    `;
    
    element.style.position = 'relative';
    element.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

// Add ripple animation to styles
const rippleStyle = document.createElement('style');
rippleStyle.textContent = `
    @keyframes rippleEffect {
        to {
            width: 300px;
            height: 300px;
            opacity: 0;
        }
    }
`;
document.head.appendChild(rippleStyle);

// ========== Chat Functionality ==========
function initChat() {
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.getElementById('chatMessages');
    
    if (!chatInput || !sendBtn || !chatMessages) return;

    // Auto-resize textarea
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 150) + 'px';
    });
    
    // Send message
    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;
        
        // Add user message
        addMessage(message, 'user');
        chatInput.value = '';
        chatInput.style.height = 'auto';
        
        // Simulate AI response
        setTimeout(() => {
            showTypingIndicator();
            setTimeout(() => {
                removeTypingIndicator();
                addMessage(generateAIResponse(message), 'system');
            }, 1500 + Math.random() * 1500);
        }, 500);
    }
    
    sendBtn.addEventListener('click', sendMessage);
    
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
}

function addMessage(text, type) {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;

    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    
    const avatar = type === 'system' ? '<i class="fas fa-robot"></i>' : '<i class="fas fa-user"></i>';
    const name = type === 'system' ? 'Neural AI' : 'شما';
    // تنظیمات منطقه زمانی برای نمایش صحیح زمان فارسی
    const time = new Date().toLocaleTimeString('fa-IR', { hour: '2-digit', minute: '2-digit' }); 
    
    // ساختار پیام
    messageDiv.innerHTML = `
        <div class="message-avatar">${avatar}</div>
        <div class="message-content">
            <div class="message-header">
                <span class="message-name">${name}</span>
                <span class="message-time">${time}</span>
            </div>
            <div class="message-text">${text}</div>
        </div>
    `;
    
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTypingIndicator() {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;

    const indicator = document.createElement('div');
    indicator.className = 'message system typing-indicator';
    indicator.innerHTML = `
        <div class="message-avatar"><i class="fas fa-robot"></i></div>
        <div class="message-content">
            <div class="typing-dots">
                <span></span><span></span><span></span>
            </div>
        </div>
    `;
    chatMessages.appendChild(indicator);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTypingIndicator() {
    const indicator = document.querySelector('.typing-indicator');
    if (indicator) indicator.remove();
}

// Add typing indicator styles
const typingStyle = document.createElement('style');
typingStyle.textContent = `
    .typing-dots {
        display: flex;
        gap: 4px;
        padding: 8px 0;
    }
    .typing-dots span {
        width: 8px;
        height: 8px;
        background: var(--primary-cyan);
        border-radius: 50%;
        animation: typingBounce 1.4s infinite ease-in-out;
    }
    .typing-dots span:nth-child(1) { animation-delay: 0s; }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typingBounce {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-10px); }
    }
`;
document.head.appendChild(typingStyle);

function generateAIResponse(message) {
    const lowerCaseMessage = message.toLowerCase();
    
    if (lowerCaseMessage.includes('اسم')) {
        return 'من Neural AI هستم، یک مدل زبان بزرگ که توسط گوگل توسعه داده شده‌ام. در خدمت شما هستم!';
    }
    if (lowerCaseMessage.includes('چطوری') || lowerCaseMessage.includes('حالت')) {
        return 'من یک هوش مصنوعی هستم و احساسی ندارم، اما آماده‌ام تا به بهترین شکل به سوالات شما پاسخ دهم. شما چطورید؟';
    }
    if (lowerCaseMessage.includes('برنامه نویسی') || lowerCaseMessage.includes('کد')) {
        return 'برنامه‌نویسی، زبان آینده است! من می‌توانم در مورد جاوا اسکریپت، پایتون، یا هر زبان دیگری که نیاز دارید، اطلاعاتی بدهم.';
    }
    if (lowerCaseMessage.includes('هوش مصنوعی')) {
        return 'هوش مصنوعی (AI) قلب تپنده دنیای تکنولوژی است. ما در این مسیر هیجان‌انگیز، همراه شما هستیم!';
    }
    
    const responses = [
        'سوال جالبی بود! بذار فکر کنم... 🤔 بر اساس تحلیل من، این موضوع از چند جنبه قابل بررسی است. اجازه بده در مورد **محاسبات کوانتومی** و تأثیر آن بر این موضوع صحبت کنیم.',
        'ممنون از سوالت! 💡 من می‌تونم کمکت کنم. اجازه بده توضیح بدم که چطور **شبکه‌های عصبی عمیق** می‌توانند این مشکل را حل کنند.',
        'بله، متوجه منظورت شدم! 🚀 این یک موضوع مهم است که باید دقیق بررسی بشه. در اینجا یک نمونه از کد **جاوا اسکریپت** برای حل این مسئله آورده شده است.',
        'چه سوال خوبی! من به عنوان یک هوش مصنوعی پیشرفته فارسی، می‌تونم بهت کمک کنم. این موضوع با استفاده از **الگوریتم‌های یادگیری ماشین** کاملاً قابل مدیریت است.',
        'عالیه! 🎯 بذار یک پاسخ جامع بهت بدم. این موضوع در حوزه **داده‌های بزرگ (Big Data)** قرار می‌گیرد و با چند تکنیک آماری پیشرفته قابل حل است.',
        'منظورتان را کاملاً درک کردم. اجازه دهید با یک مثال ساده از **APIهای Neural AI** نحوه پیاده‌سازی این قابلیت را نشان دهم.',
    ];
    
    return responses[Math.floor(Math.random() * responses.length)];
}

// ========== Typing Effect (برای المان‌های عنوان یا نمایش کد) ==========
function initTypingEffect() {
    document.querySelectorAll('.typing-text').forEach(element => {
        const text = element.getAttribute('data-text');
        if (text) {
            startTyping(element, text, 0, 80); // سرعت 80 میلی‌ثانیه برای هر کاراکتر
        }
    });
}

function startTyping(element, text, i, speed) {
    if (i < text.length) {
        element.innerHTML += text.charAt(i);
        setTimeout(() => startTyping(element, text, i + 1, speed), speed);
    } else {
        // اختیاری: اضافه کردن نشانگر چشمک‌زن بعد از پایان تایپ
        element.innerHTML += '<span class="cursor">|</span>'; 
    }
}

// Add cursor blinking style
const cursorStyle = document.createElement('style');
cursorStyle.textContent = `
    .cursor {
        display: inline-block;
        animation: blink 0.8s infinite;
        font-weight: 300;
        margin-right: -5px;
        color: var(--primary-cyan);
    }
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }
    .typing-text {
        min-height: 1.2em; /* برای جلوگیری از پرش المان */
    }
`;
document.head.appendChild(cursorStyle);

// ========== CountUp Animation ==========
function initCountUp() {
    const counters = document.querySelectorAll('.count-number');
    
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const finalValue = parseInt(target.getAttribute('data-final'), 10);
                animateCount(target, finalValue);
                observer.unobserve(target); // اجرای یک بار
            }
        });
    }, { threshold: 0.5 }); // وقتی 50 درصد المان در دید است

    counters.forEach(counter => {
        observer.observe(counter);
    });
}

function animateCount(element, finalValue, duration = 2000) {
    let startTimestamp = null;
    const startValue = 0;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = timestamp - startTimestamp;
        const currentProgress = Math.min(progress / duration, 1);
        const currentValue = Math.floor(currentProgress * (finalValue - startValue) + startValue);
        
        element.textContent = currentValue.toLocaleString('fa-IR'); // فرمت فارسی
        
        if (currentProgress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    
    window.requestAnimationFrame(step);
}

// ========== Scroll Animations (استفاده از کلاس‌های CSS) ==========
function initScrollAnimations() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // اگر می‌خواهید فقط یک بار اجرا شود:
                // observer.unobserve(entry.target); 
            } else {
                // اگر می‌خواهید با خارج شدن از دید، انیمیشن معکوس شود (اختیاری)
                // entry.target.classList.remove('visible');
            }
        });
    }, {
        threshold: 0.1 // وقتی 10 درصد از المان در دید است
    });
    
    elements.forEach(element => {
        observer.observe(element);
    });

    // اضافه کردن استایل‌های پایه برای انیمیشن‌های اسکرول (برای نمایش بهتر)
    const scrollAnimStyle = document.createElement('style');
    scrollAnimStyle.textContent = `
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .animate-on-scroll.fade-in {
            transform: none;
            transition: opacity 1s ease-out;
        }
        .animate-on-scroll.slide-right {
            transform: translateX(-50px);
        }
        .animate-on-scroll.slide-right.visible {
            transform: translateX(0);
        }
    `;
    document.head.appendChild(scrollAnimStyle);
}
