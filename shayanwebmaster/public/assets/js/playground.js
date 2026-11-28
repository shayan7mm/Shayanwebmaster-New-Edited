/* ============================================
   NEURAL AI PLAYGROUND - JAVASCRIPT
   Version: 2.0.0
   Author: Neural AI Team
   Theme: Cyberpunk Matrix
   ============================================ */

'use strict';

// ============================================
// GLOBAL VARIABLES & CONFIGURATION
// ============================================
const CONFIG = {
    apiEndpoint: 'https://your-endpoint-api/v2',
    typingSpeed: 80,
    typingDeleteSpeed: 40,
    typingPauseTime: 2000,
    matrixFPS: 20,
    particleCount: 50,
    preloaderMinTime: 2500,
    toastDuration: 4000,
    animationDuration: 300,
    debounceDelay: 200
};

const TYPING_TEXTS = [
    'یه شعر عاشقانه فارسی بنویس...',
    'کد یه وبسایت فروشگاهی بنویس...',
    'یه تصویر سایبرپانک بساز...',
    'داده‌های فروش رو تحلیل کن...',
    'این متن رو به انگلیسی ترجمه کن...',
    'یه داستان کوتاه علمی-تخیلی بنویس...',
    'برنامه غذایی هفتگی پیشنهاد بده...'
];

const AI_RESPONSES = [
    'سوال جالبی بود! 🤔 بذار بررسی کنم...',
    'ممنون از سوالت! 💡 این هم پاسخ من:',
    'عالیه! 🚀 بذار کمکت کنم...',
    'چه سوال خوبی! 🎯 اینم جوابش:',
    'متوجه شدم! ✨ این هم نتیجه:'
];

// State Management
const STATE = {
    currentTab: 'chat',
    isLoading: false,
    isDarkMode: true,
    chatHistory: [],
    generatedImages: [],
    generatedCodes: [],
    audioPlaying: false
};

// ============================================
// UTILITY FUNCTIONS
// ============================================

/**
 * Debounce function to limit function calls
 */
function debounce(func, wait = CONFIG.debounceDelay) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function for scroll events
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Convert English numbers to Persian
 */
function toPersianNumber(num) {
    const persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    return num.toString().replace(/\d/g, d => persianDigits[d]);
}

/**
 * Format large numbers with Persian formatting
 */
function formatNumber(num) {
    if (num >= 1000000) {
        return toPersianNumber((num / 1000000).toFixed(1)) + 'M';
    } else if (num >= 1000) {
        return toPersianNumber((num / 1000).toFixed(0)) + 'K';
    }
    return toPersianNumber(num);
}

/**
 * Get current time in Persian format
 */
function getCurrentTime() {
    return new Date().toLocaleTimeString('fa-IR', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
}

/**
 * Generate unique ID
 */
function generateId() {
    return 'id_' + Math.random().toString(36).substr(2, 9);
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Sleep function for async operations
 */
function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

// ============================================
// DOM READY - MAIN INITIALIZATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Neural AI Playground Initializing...');
    
    initPreloader();
    initMatrixRain();
    initParticles();
    initGlowOrbs();
    initNavbar();
    initTabs();
    initChat();
    initImageGenerator();
    initCodeGenerator();
    initVoiceGenerator();
    initAnalyzer();
    initTypingEffect();
    initCountUp();
    initScrollAnimations();
    initKeyboardShortcuts();
    initThemeToggle();
    initBackToTop();
    initTooltips();
    initModals();
    initToast();
    
    console.log('✅ Neural AI Playground Ready!');
});

// ============================================
// PRELOADER
// ============================================
function initPreloader() {
    const preloader = document.getElementById('preloader');
    const progressBar = document.querySelector('.preloader-progress-bar');
    const percentText = document.querySelector('.preloader-percent');
    
    if (!preloader) return;
    
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress > 100) progress = 100;
        
        if (progressBar) {
            progressBar.style.width = progress + '%';
        }
        if (percentText) {
            percentText.textContent = toPersianNumber(Math.floor(progress)) + '%';
        }
        
        if (progress >= 100) {
            clearInterval(interval);
        }
    }, 200);
    
    window.addEventListener('load', function() {
        setTimeout(() => {
            progress = 100;
            if (progressBar) progressBar.style.width = '100%';
            if (percentText) percentText.textContent = '۱۰۰%';
            
            setTimeout(() => {
                preloader.classList.add('hidden');
                document.body.style.overflow = 'auto';
                document.body.classList.add('loaded');
                
                // Trigger entrance animations
                triggerEntranceAnimations();
            }, 500);
        }, CONFIG.preloaderMinTime);
    });
    
    // Fallback - hide after 6 seconds
    setTimeout(() => {
        if (!preloader.classList.contains('hidden')) {
            preloader.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }, 6000);
}

function triggerEntranceAnimations() {
    const animatedElements = document.querySelectorAll('[class*="animate-"]');
    animatedElements.forEach((el, index) => {
        setTimeout(() => {
            el.classList.add('animated');
        }, index * 100);
    });
}

// ============================================
// MATRIX RAIN BACKGROUND
// ============================================
function initMatrixRain() {
    const canvas = document.getElementById('matrixCanvas');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    // Canvas sizing
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resizeCanvas();
    window.addEventListener('resize', debounce(resizeCanvas, 200));
    
    // Matrix characters - Persian + English + Symbols
    const chars = 'ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهی۰۱۲۳۴۵۶۷۸۹0123456789@#$%^&*NEURAL<>{}[]|/\\';
    const charArray = chars.split('');
    
    const fontSize = 14;
    let columns = Math.floor(canvas.width / fontSize);
    
    // Drops array
    let drops = [];
    for (let i = 0; i < columns; i++) {
        drops[i] = Math.random() * -100;
    }
    
    // Colors for variety
    const colors = ['#00ffff', '#00ff88', '#ff00ff', '#8b5cf6', '#00ffff'];
    
    // Draw function
    function draw() {
        // Trail effect
        ctx.fillStyle = 'rgba(10, 10, 15, 0.05)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        ctx.font = fontSize + 'px "Courier New", monospace';
        
        for (let i = 0; i < drops.length; i++) {
            // Random character
            const char = charArray[Math.floor(Math.random() * charArray.length)];
            
            // Color selection (mostly cyan)
            const colorIndex = Math.random() > 0.8 ? 
                Math.floor(Math.random() * colors.length) : 0;
            
            // Brightness variation
            const alpha = 0.5 + Math.random() * 0.5;
            ctx.fillStyle = colors[colorIndex];
            ctx.globalAlpha = alpha;
            
            // Glow effect for some characters
            if (Math.random() > 0.97) {
                ctx.shadowBlur = 15;
                ctx.shadowColor = colors[colorIndex];
            } else {
                ctx.shadowBlur = 0;
            }
            
            // Draw character
            ctx.fillText(char, i * fontSize, drops[i] * fontSize);
            
            // Reset shadow
            ctx.shadowBlur = 0;
            ctx.globalAlpha = 1;
            
            // Reset drop
            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            
            drops[i]++;
        }
    }
    
    // Animation loop with FPS control
    let lastTime = 0;
    const interval = 1000 / CONFIG.matrixFPS;
    
    function animate(currentTime) {
        requestAnimationFrame(animate);
        
        const delta = currentTime - lastTime;
        if (delta > interval) {
            lastTime = currentTime - (delta % interval);
            draw();
        }
    }
    requestAnimationFrame(animate);
}

// ============================================
// FLOATING PARTICLES
// ============================================
function initParticles() {
    const container = document.getElementById('particles');
    if (!container) return;
    
    for (let i = 0; i < CONFIG.particleCount; i++) {
        createParticle(container);
    }
}

function createParticle(container) {
    const particle = document.createElement('div');
    particle.className = 'particle';
    
    // Random properties
    const size = Math.random() * 4 + 2;
    const left = Math.random() * 100;
    const duration = Math.random() * 20 + 15;
    const delay = Math.random() * 20;
    
    // Styling
    particle.style.cssText = `
        position: absolute;
        left: ${left}%;
        bottom: -10px;
        width: ${size}px;
        height: ${size}px;
        background: ${Math.random() > 0.5 ? '#00ffff' : '#ff00ff'};
        border-radius: 50%;
        opacity: ${Math.random() * 0.5 + 0.3};
        animation: floatUp ${duration}s linear ${delay}s infinite;
        pointer-events: none;
        filter: blur(${Math.random() > 0.7 ? '1px' : '0'});
    `;
    
    container.appendChild(particle);
}

// Add particle animation
const particleStyle = document.createElement('style');
particleStyle.textContent = `
    @keyframes floatUp {
        0% {
            transform: translateY(0) translateX(0) scale(1);
            opacity: 0;
        }
        10% {
            opacity: 0.6;
        }
        90% {
            opacity: 0.6;
        }
        100% {
            transform: translateY(-100vh) translateX(${Math.random() * 100 - 50}px) scale(0.5);
            opacity: 0;
        }
    }
`;
document.head.appendChild(particleStyle);

// ============================================
// GLOWING ORBS
// ============================================
function initGlowOrbs() {
    const orbs = document.querySelectorAll('.orb');
    
    orbs.forEach((orb, index) => {
        // Random starting position
        orb.style.left = Math.random() * 80 + 10 + '%';
        orb.style.top = Math.random() * 80 + 10 + '%';
        
        // Animate orbs
        animateOrb(orb, index);
    });
}

function animateOrb(orb, index) {
    const duration = 20000 + index * 5000;
    
    function move() {
        const x = Math.random() * 80 + 10;
        const y = Math.random() * 80 + 10;
        
        orb.style.transition = `all ${duration}ms ease-in-out`;
        orb.style.left = x + '%';
        orb.style.top = y + '%';
    }
    
    move();
    setInterval(move, duration);
}

// ============================================
// NAVBAR
// ============================================
function initNavbar() {
    const navbar = document.getElementById('navbar');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (!navbar) return;
    
    // Scroll effect
    const handleScroll = throttle(() => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }, 100);
    
    window.addEventListener('scroll', handleScroll);
    
    // Mobile toggle
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });
    }
    
    // Close menu on link click
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu) navMenu.classList.remove('active');
            if (navToggle) navToggle.classList.remove('active');
            document.body.classList.remove('menu-open');
        });
    });
    
    // Submenu handling
    const submenuItems = document.querySelectorAll('.has-submenu');
    submenuItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.classList.add('submenu-open');
        });
        item.addEventListener('mouseleave', () => {
            item.classList.remove('submenu-open');
        });
        
        // Touch support
        item.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                e.preventDefault();
                item.classList.toggle('submenu-open');
            }
        });
    });
    
    // Close menu on outside click
    document.addEventListener('click', (e) => {
        if (!navbar.contains(e.target) && navMenu?.classList.contains('active')) {
            navMenu.classList.remove('active');
            navToggle?.classList.remove('active');
            document.body.classList.remove('menu-open');
        }
    });
}

// ============================================
// TAB SWITCHING
// ============================================
function initTabs() {
    const tabs = document.querySelectorAll('.tab-card');
    const panels = document.querySelectorAll('.interface-panel');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetId = this.getAttribute('data-tab');
            
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Update active panel
            panels.forEach(panel => panel.classList.remove('active'));
            const targetPanel = document.getElementById(`panel-${targetId}`);
            if (targetPanel) {
                targetPanel.classList.add('active');
                
                // Add entrance animation
                targetPanel.style.animation = 'fadeInUp 0.5s ease forwards';
            }
            
            // Update state
            STATE.currentTab = targetId;
            
            // Create ripple effect
            createRipple(this, event);
            
            // Smooth scroll to playground
            const playgroundMain = document.getElementById('playground-main');
            if (playgroundMain && window.innerWidth <= 768) {
                playgroundMain.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

function createRipple(element, event) {
    const ripple = document.createElement('div');
    const rect = element.getBoundingClientRect();
    
    const x = (event?.clientX || rect.left + rect.width / 2) - rect.left;
    const y = (event?.clientY || rect.top + rect.height / 2) - rect.top;
    
    ripple.style.cssText = `
        position: absolute;
        left: ${x}px;
        top: ${y}px;
        width: 0;
        height: 0;
        background: rgba(0, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: rippleEffect 0.6s ease-out forwards;
        pointer-events: none;
    `;
    
    element.style.position = 'relative';
    element.style.overflow = 'hidden';
    element.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

// Add ripple animation
const rippleStyle = document.createElement('style');
rippleStyle.textContent = `
    @keyframes rippleEffect {
        to {
            width: 300px;
            height: 300px;
            opacity: 0;
        }
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(rippleStyle);

// ============================================
// CHAT FUNCTIONALITY
// ============================================
function initChat() {
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.getElementById('chatMessages');
    const chatClear = document.getElementById('chatClear');
    const quickBtns = document.querySelectorAll('.quick-btn');
    
    if (!chatInput || !sendBtn) return;
    
    // Auto-resize textarea
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 150) + 'px';
    });
    
    // Send message on button click
    sendBtn.addEventListener('click', () => sendMessage());
    
    // Send message on Ctrl+Enter
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
            e.preventDefault();
            sendMessage();
        }
        // Also send on just Enter (without Shift)
        if (e.key === 'Enter' && !e.shiftKey && !e.ctrlKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    // Clear chat
    if (chatClear) {
        chatClear.addEventListener('click', () => {
            if (confirm('آیا از پاک کردن تاریخچه چت مطمئن هستید؟')) {
                clearChat();
            }
        });
    }
    
    // Quick prompts
    quickBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const prompt = this.getAttribute('data-prompt');
            chatInput.value = prompt;
            chatInput.focus();
            chatInput.dispatchEvent(new Event('input'));
        });
    });
}

function sendMessage() {
    const chatInput = document.getElementById('chatInput');
    const message = chatInput.value.trim();
    
    if (!message || STATE.isLoading) return;
    
    // Add user message
    addChatMessage(message, 'user');
    
    // Clear input
    chatInput.value = '';
    chatInput.style.height = 'auto';
    
    // Save to history
    STATE.chatHistory.push({ role: 'user', content: message });
    
    // Show loading state
    STATE.isLoading = true;
    showTypingIndicator();
    
    // Simulate AI response
    const responseTime = 1500 + Math.random() * 2000;
    setTimeout(() => {
        removeTypingIndicator();
        
        const response = generateAIResponse(message);
        addChatMessage(response, 'system');
        STATE.chatHistory.push({ role: 'assistant', content: response });
        
        STATE.isLoading = false;
    }, responseTime);
}

function addChatMessage(text, type) {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.id = generateId();
    
    const avatar = type === 'system' 
        ? '<i class="fas fa-robot"></i>' 
        : '<i class="fas fa-user"></i>';
    const name = type === 'system' ? 'Neural AI' : 'شما';
    const time = getCurrentTime();
    
    messageDiv.innerHTML = `
        <div class="message-avatar">${avatar}</div>
        <div class="message-content">
            <div class="message-header">
                <span class="message-name">${name}</span>
                <span class="message-time">${time}</span>
            </div>
            <div class="message-text">${formatMessageText(text)}</div>
            ${type === 'system' ? `
                <div class="message-actions">
                    <button class="msg-action" title="کپی" onclick="copyMessageText(this)">
                        <i class="fas fa-copy"></i>
                    </button>
                    <button class="msg-action" title="پسندیدم">
                        <i class="fas fa-thumbs-up"></i>
                    </button>
                    <button class="msg-action" title="نپسندیدم">
                        <i class="fas fa-thumbs-down"></i>
                    </button>
                </div>
            ` : ''}
        </div>
    `;
    
    chatMessages.appendChild(messageDiv);
    
    // Scroll to bottom
    chatMessages.scrollTo({
        top: chatMessages.scrollHeight,
        behavior: 'smooth'
    });
    
    // Animate entrance
    messageDiv.style.animation = 'messageSlideIn 0.3s ease forwards';
}

function formatMessageText(text) {
    // Convert markdown-like syntax to HTML
    let formatted = escapeHtml(text);
    
    // Bold text
    formatted = formatted.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    
    // Code blocks
    formatted = formatted.replace(/`(.*?)`/g, '<code>$1</code>');
    
    // Line breaks
    formatted = formatted.replace(/\n/g, '<br>');
    
    return formatted;
}

function showTypingIndicator() {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;
    
    const indicator = document.createElement('div');
    indicator.className = 'message system typing-indicator';
    indicator.id = 'typingIndicator';
    indicator.innerHTML = `
        <div class="message-avatar"><i class="fas fa-robot"></i></div>
        <div class="message-content">
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    `;
    
    chatMessages.appendChild(indicator);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTypingIndicator() {
    const indicator = document.getElementById('typingIndicator');
    if (indicator) {
        indicator.remove();
    }
}

function clearChat() {
    const chatMessages = document.getElementById('chatMessages');
    if (!chatMessages) return;
    
    // Keep only the welcome message
    const messages = chatMessages.querySelectorAll('.message:not(:first-child)');
    messages.forEach(msg => msg.remove());
    
    STATE.chatHistory = [];
    showToast('تاریخچه چت پاک شد', 'success');
}

function generateAIResponse(message) {
    // Simple response generator - in production, this would call the API
    const lowerMessage = message.toLowerCase();
    
    if (lowerMessage.includes('سلام') || lowerMessage.includes('درود')) {
        return 'سلام! 👋 چطور می‌تونم کمکت کنم؟ هر سوالی داری بپرس!';
    }
    
    if (lowerMessage.includes('شعر')) {
        return `
🌙 **در دل شب‌های تنهایی من**

در دل شب‌های تنهایی من
ستاره‌ها می‌خوانند نامت را
و ماه، آینه‌ی روی توست
که می‌تابد در قلب شب‌های سیاه

دلم تنگ است برای نگاهت
برای دستان گرم و مهربانت
بیا که بی‌تو این شب‌ها
سحر نمی‌شود، سحر نمی‌شود...

✨ _این شعر توسط Neural AI سروده شد_
        `.trim();
    }
    
    if (lowerMessage.includes('هوش مصنوعی') || lowerMessage.includes('ai')) {
        return `
🤖 **هوش مصنوعی چیست؟**

هوش مصنوعی (AI) شاخه‌ای از علوم کامپیوتر است که هدفش ساخت سیستم‌هایی است که می‌توانند:

• **یادگیری**: از داده‌ها یاد بگیرند
• **استدلال**: تصمیم‌گیری کنند
• **درک زبان**: متن و گفتار را بفهمند
• **بینایی**: تصاویر را تحلیل کنند

من، **Neural AI**، یک نمونه از هوش مصنوعی مولد (Generative AI) هستم که می‌تونم متن، کد، و ایده‌های جدید تولید کنم! 🚀
        `.trim();
    }
    
    if (lowerMessage.includes('کد') || lowerMessage.includes('برنامه')) {
        return `
💻 **حتماً! اینجا یک نمونه کد ساده برات نوشتم:**

\`\`\`javascript
// تابع سلام به کاربر
function sayHello(name) {
    return \`سلام \${name}! به Neural AI خوش آمدی! 🚀\`;
}

console.log(sayHello('دوست من'));
\`\`\`

می‌خوای کد پیچیده‌تری بنویسم؟ فقط بگو چه نوع پروژه‌ای نیاز داری! 🎯
        `.trim();
    }
    
    // Default responses
    const randomIndex = Math.floor(Math.random() * AI_RESPONSES.length);
    return AI_RESPONSES[randomIndex] + '\n\nاین یک پاسخ نمونه است. برای دسترسی به قابلیت‌های کامل، لطفاً به **app.neural.ai** مراجعه کنید! 🌟';
}

// Global function for copying message text
window.copyMessageText = function(button) {
    const messageText = button.closest('.message-content').querySelector('.message-text').textContent;
    navigator.clipboard.writeText(messageText).then(() => {
        showToast('متن کپی شد!', 'success');
        button.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-copy"></i>';
        }, 2000);
    });
};

// Add message animation
const messageStyle = document.createElement('style');
messageStyle.textContent = `
    @keyframes messageSlideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .typing-dots {
        display: flex;
        gap: 4px;
        padding: 10px 0;
    }
    .typing-dots span {
        width: 8px;
        height: 8px;
        background: var(--primary-cyan, #00ffff);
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
document.head.appendChild(messageStyle);

// ============================================
// IMAGE GENERATOR
// ============================================
function initImageGenerator() {
    const generateBtn = document.getElementById('generateImage');
    const imagePrompt = document.getElementById('imagePrompt');
    const imageOutput = document.getElementById('imageOutput');
    const styleBtns = document.querySelectorAll('.style-btn');
    const sizeBtns = document.querySelectorAll('.size-btn');
    const countBtns = document.querySelectorAll('.count-btn');
    
    if (!generateBtn) return;
    
    let selectedStyle = 'realistic';
    let selectedSize = '16:9';
    let selectedCount = 2;
    
    // Style selection
    styleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            styleBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedStyle = this.getAttribute('data-style');
        });
    });
    
    // Size selection
    sizeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            sizeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedSize = this.getAttribute('data-size');
        });
    });
    
    // Count selection
    countBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            countBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedCount = parseInt(this.getAttribute('data-count'));
        });
    });
    
    // Generate images
    generateBtn.addEventListener('click', async function() {
        const prompt = imagePrompt?.value.trim();
        
        if (!prompt) {
            showToast('لطفاً توضیح تصویر را وارد کنید', 'error');
            imagePrompt?.focus();
            return;
        }
        
        // Show loading state
        this.classList.add('loading');
        this.disabled = true;
        
        // Clear previous output
        if (imageOutput) {
            imageOutput.innerHTML = `
                <div class="generating-state">
                    <div class="generating-animation">
                        <div class="generating-circle"></div>
                        <div class="generating-circle"></div>
                        <div class="generating-circle"></div>
                    </div>
                    <p>در حال تولید تصویر...</p>
                    <span class="generating-info">سبک: ${selectedStyle} | ابعاد: ${selectedSize} | تعداد: ${toPersianNumber(selectedCount)}</span>
                </div>
            `;
        }
        
        // Simulate image generation
        await sleep(3000 + Math.random() * 2000);
        
        // Generate placeholder images
        const images = [];
        for (let i = 0; i < selectedCount; i++) {
            // Using placeholder images - in production, these would come from the API
            images.push({
                url: `https://picsum.photos/seed/${Date.now() + i}/800/600`,
                prompt: prompt
            });
        }
        
        // Display images
        displayGeneratedImages(images);
        
        // Reset button
        this.classList.remove('loading');
        this.disabled = false;
        
        showToast(`${toPersianNumber(selectedCount)} تصویر با موفقیت تولید شد!`, 'success');
    });
}

function displayGeneratedImages(images) {
    const imageOutput = document.getElementById('imageOutput');
    if (!imageOutput) return;
    
    imageOutput.innerHTML = `
        <div class="generated-images-grid">
            ${images.map((img, index) => `
                <div class="generated-image-card" style="animation-delay: ${index * 0.2}s">
                    <img src="${img.url}" alt="تصویر تولید شده ${index + 1}" loading="lazy">
                    <div class="image-overlay">
                        <div class="image-actions">
                            <button class="img-action-btn" onclick="downloadImage('${img.url}')" title="دانلود">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="img-action-btn" onclick="openImageFullscreen('${img.url}')" title="بزرگنمایی">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button class="img-action-btn" onclick="regenerateImage(${index})" title="تولید مجدد">
                                <i class="fas fa-redo"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
    
    STATE.generatedImages = images;
}

// Global image functions
window.downloadImage = function(url) {
    const link = document.createElement('a');
    link.href = url;
    link.download = `neural-ai-image-${Date.now()}.jpg`;
    link.click();
    showToast('دانلود تصویر شروع شد', 'success');
};

window.openImageFullscreen = function(url) {
    const modal = document.createElement('div');
    modal.className = 'image-fullscreen-modal';
    modal.innerHTML = `
        <div class="fullscreen-overlay" onclick="this.parentElement.remove()"></div>
        <div class="fullscreen-content">
            <img src="${url}" alt="تصویر بزرگ">
            <button class="fullscreen-close" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    document.body.appendChild(modal);
};

window.regenerateImage = function(index) {
    showToast('در حال تولید مجدد تصویر...', 'info');
    // In production, this would regenerate the specific image
};

// ============================================
// CODE GENERATOR
// ============================================
function initCodeGenerator() {
    const generateBtn = document.getElementById('generateCode');
    const codePrompt = document.getElementById('codePrompt');
    const codeOutput = document.getElementById('codeOutput');
    const codeContent = document.getElementById('codeContent');
    const codeLanguage = document.getElementById('codeLanguage');
    const copyCode = document.getElementById('copyCode');
    const downloadCode = document.getElementById('downloadCode');
    const runCode = document.getElementById('runCode');
    const templateBtns = document.querySelectorAll('.template-btn');
    
    if (!generateBtn) return;
    
    // Template buttons
    templateBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const template = this.getAttribute('data-template');
            const templates = {
                'api': 'یک REST API کامل با Express.js برای مدیریت کاربران بنویس',
                'auth': 'سیستم احراز هویت با JWT و Node.js پیاده‌سازی کن',
                'crud': 'عملیات CRUD کامل برای مدیریت محصولات با MongoDB بنویس',
                'component': 'یک کامپوننت React برای فرم ثبت‌نام با validation بنویس',
                'algorithm': 'الگوریتم مرتب‌سازی سریع (Quick Sort) را پیاده‌سازی کن'
            };
            
            if (codePrompt) {
                codePrompt.value = templates[template] || '';
                codePrompt.focus();
            }
        });
    });
    
    // Generate code
    generateBtn.addEventListener('click', async function() {
        const prompt = codePrompt?.value.trim();
        const language = codeLanguage?.value || 'javascript';
        
        if (!prompt) {
            showToast('لطفاً درخواست کد را وارد کنید', 'error');
            codePrompt?.focus();
            return;
        }
        
        // Show loading state
        this.classList.add('loading');
        this.disabled = true;
        
        if (codeContent) {
            codeContent.innerHTML = '<span class="code-generating">در حال تولید کد...</span>';
        }
        
        // Simulate code generation
        await sleep(2000 + Math.random() * 1500);
        
        // Generate sample code based on language
        const generatedCode = generateSampleCode(language, prompt);
        
        // Display code with syntax highlighting
        if (codeContent) {
            codeContent.textContent = generatedCode;
            highlightCode(codeContent, language);
        }
        
        // Reset button
        this.classList.remove('loading');
        this.disabled = false;
        
        showToast('کد با موفقیت تولید شد!', 'success');
    });
    
    // Copy code
    if (copyCode) {
        copyCode.addEventListener('click', function() {
            const code = codeContent?.textContent || '';
            navigator.clipboard.writeText(code).then(() => {
                showToast('کد کپی شد!', 'success');
                this.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-copy"></i>';
                }, 2000);
            });
        });
    }
    
    // Download code
    if (downloadCode) {
        downloadCode.addEventListener('click', function() {
            const code = codeContent?.textContent || '';
            const language = codeLanguage?.value || 'javascript';
            const extensions = {
                'javascript': 'js',
                'python': 'py',
                'php': 'php',
                'java': 'java',
                'csharp': 'cs',
                'cpp': 'cpp',
                'go': 'go',
                'rust': 'rs',
                'sql': 'sql',
                'html': 'html'
            };
            
            const blob = new Blob([code], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `neural-code.${extensions[language] || 'txt'}`;
            link.click();
            URL.revokeObjectURL(url);
            
            showToast('فایل کد دانلود شد', 'success');
        });
    }
    
    // Run code (simulation)
    if (runCode) {
        runCode.addEventListener('click', function() {
            showToast('قابلیت اجرای کد به زودی اضافه می‌شود!', 'info');
        });
    }
}

function generateSampleCode(language, prompt) {
    const samples = {
        javascript: `// Neural AI Generated Code
// Request: ${prompt}

const express = require('express');
const app = express();

// Middleware
app.use(express.json());

// Routes
app.get('/api/users', async (req, res) => {
    try {
        const users = await User.find();
        res.json({ success: true, data: users });
    } catch (error) {
        res.status(500).json({ success: false, error: error.message });
    }
});

app.post('/api/users', async (req, res) => {
    try {
        const user = new User(req.body);
        await user.save();
        res.status(201).json({ success: true, data: user });
    } catch (error) {
        res.status(400).json({ success: false, error: error.message });
    }
});

// Start server
const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
    console.log(\`🚀 Server running on port \${PORT}\`);
});`,
        
        python: `# Neural AI Generated Code
# Request: ${prompt}

from flask import Flask, jsonify, request
from flask_sqlalchemy import SQLAlchemy

app = Flask(__name__)
app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///database.db'
db = SQLAlchemy(app)

class User(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    name = db.Column(db.String(100), nullable=False)
    email = db.Column(db.String(100), unique=True, nullable=False)

@app.route('/api/users', methods=['GET'])
def get_users():
    users = User.query.all()
    return jsonify([{'id': u.id, 'name': u.name, 'email': u.email} for u in users])

@app.route('/api/users', methods=['POST'])
def create_user():
    data = request.get_json()
    user = User(name=data['name'], email=data['email'])
    db.session.add(user)
    db.session.commit()
    return jsonify({'id': user.id, 'name': user.name, 'email': user.email}), 201

if __name__ == '__main__':
    app.run(debug=True)`,
        
        php: `<?php
// Neural AI Generated Code
// Request: ${prompt}

class UserController {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getUsers() {
        $stmt = $this->db->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function createUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->execute([$data['name'], $data['email']]);
        return ['id' => $this->db->lastInsertId(), ...$data];
    }
}

// Usage
$controller = new UserController($pdo);
echo json_encode($controller->getUsers());
?>`
    };
    
    return samples[language] || samples.javascript;
}

function highlightCode(element, language) {
    // Simple syntax highlighting - in production, use a library like Prism.js
    const code = element.textContent;
    let highlighted = escapeHtml(code);
    
    // Keywords
    const keywords = {
        javascript: ['const', 'let', 'var', 'function', 'return', 'if', 'else', 'for', 'while', 'try', 'catch', 'async', 'await', 'class', 'new', 'require', 'export', 'import', 'from'],
        python: ['def', 'class', 'return', 'if', 'else', 'for', 'while', 'try', 'except', 'import', 'from', 'as', 'with', 'True', 'False', 'None'],
        php: ['function', 'class', 'return', 'if', 'else', 'foreach', 'while', 'try', 'catch', 'public', 'private', 'protected', 'new', 'echo']
    };
    
    // Apply simple highlighting
    const langKeywords = keywords[language] || keywords.javascript;
    langKeywords.forEach(keyword => {
        const regex = new RegExp(`\\b${keyword}\\b`, 'g');
        highlighted = highlighted.replace(regex, `<span class="keyword">${keyword}</span>`);
    });
    
    // Strings
    highlighted = highlighted.replace(/(["'`])(.*?)\1/g, '<span class="string">$1$2$1</span>');
    
    // Comments
    highlighted = highlighted.replace(/(\/\/.*$)/gm, '<span class="comment">$1</span>');
    highlighted = highlighted.replace(/(#.*$)/gm, '<span class="comment">$1</span>');
    
    element.innerHTML = highlighted;
}

// ============================================
// VOICE GENERATOR
// ============================================
function initVoiceGenerator() {
    const generateBtn = document.getElementById('generateVoice');
    const voiceText = document.getElementById('voiceText');
    const charCount = document.getElementById('voiceCharCount');
    const voiceBtns = document.querySelectorAll('.voice-btn');
    const speedSlider = document.getElementById('voiceSpeed');
    const pitchSlider = document.getElementById('voicePitch');
    const speedValue = document.getElementById('speedValue');
    const pitchValue = document.getElementById('pitchValue');
    const audioOutput = document.getElementById('audioOutput');
    
    if (!generateBtn) return;
    
    let selectedVoice = 'male-1';
    
    // Character count
    if (voiceText && charCount) {
        voiceText.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = toPersianNumber(count);
            
            if (count > 1000) {
                charCount.parentElement.classList.add('error');
            } else {
                charCount.parentElement.classList.remove('error');
            }
        });
    }
    
    // Voice selection
    voiceBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            voiceBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedVoice = this.getAttribute('data-voice');
        });
    });
    
    // Speed slider
    if (speedSlider && speedValue) {
        speedSlider.addEventListener('input', function() {
            speedValue.textContent = this.value + 'x';
        });
    }
    
    // Pitch slider
    if (pitchSlider && pitchValue) {
        pitchSlider.addEventListener('input', function() {
            pitchValue.textContent = this.value + 'x';
        });
    }
    
    // Generate voice
    generateBtn.addEventListener('click', async function() {
        const text = voiceText?.value.trim();
        
        if (!text) {
            showToast('لطفاً متن را وارد کنید', 'error');
            voiceText?.focus();
            return;
        }
        
        if (text.length > 1000) {
            showToast('متن نباید بیشتر از ۱۰۰۰ کاراکتر باشد', 'error');
            return;
        }
        
        // Show loading state
        this.classList.add('loading');
        this.disabled = true;
        
        if (audioOutput) {
            audioOutput.innerHTML = `
                <div class="audio-generating">
                    <div class="audio-wave-animation">
                        ${Array(20).fill('<span></span>').join('')}
                    </div>
                    <p>در حال تولید صدا...</p>
                </div>
            `;
        }
        
        // Simulate voice generation
        await sleep(2500 + Math.random() * 1500);
        
        // Display audio player
        displayAudioPlayer();
        
        // Reset button
        this.classList.remove('loading');
        this.disabled = false;
        
        showToast('صدا با موفقیت تولید شد!', 'success');
    });
}

function displayAudioPlayer() {
    const audioOutput = document.getElementById('audioOutput');
    if (!audioOutput) return;
    
    audioOutput.innerHTML = `
        <div class="audio-player">
            <div class="audio-waveform" id="audioWaveform">
                ${Array(50).fill('<span class="wave-bar"></span>').join('')}
            </div>
            <div class="audio-controls">
                <button class="audio-btn" id="audioPlayBtn">
                    <i class="fas fa-play"></i>
                </button>
                <div class="audio-progress-container">
                    <div class="audio-progress">
                        <div class="audio-progress-bar" style="width: 0%"></div>
                    </div>
                    <div class="audio-time">
                        <span class="current-time">۰۰:۰۰</span>
                        <span class="total-time">۰۰:۱۵</span>
                    </div>
                </div>
                <button class="audio-btn" id="audioDownloadBtn">
                    <i class="fas fa-download"></i>
                </button>
            </div>
        </div>
    `;
    
    // Initialize audio controls
    const playBtn = document.getElementById('audioPlayBtn');
    const downloadBtn = document.getElementById('audioDownloadBtn');
    
    let isPlaying = false;
    
    if (playBtn) {
        playBtn.addEventListener('click', function() {
            isPlaying = !isPlaying;
            this.innerHTML = isPlaying ? '<i class="fas fa-pause"></i>' : '<i class="fas fa-play"></i>';
            
            if (isPlaying) {
                animateWaveform();
            }
        });
    }
    
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function() {
            showToast('در حال آماده‌سازی فایل صوتی...', 'info');
        });
    }
}

function animateWaveform() {
    const bars = document.querySelectorAll('.wave-bar');
    bars.forEach((bar, index) => {
        bar.style.animation = `waveAnimation 0.5s ease-in-out ${index * 0.02}s infinite alternate`;
    });
}

// Add wave animation
const waveStyle = document.createElement('style');
waveStyle.textContent = `
    @keyframes waveAnimation {
        from { height: 10%; }
        to { height: ${50 + Math.random() * 50}%; }
    }
`;
document.head.appendChild(waveStyle);

// ============================================
// DATA ANALYZER
// ============================================
function initAnalyzer() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const uploadedFile = document.getElementById('uploadedFile');
    const removeFileBtn = document.getElementById('removeFile');
    const analyzeBtn = document.getElementById('analyzeData');
    const analysisTypeBtns = document.querySelectorAll('.analysis-type-btn');
    const analysisQuestion = document.getElementById('analysisQuestion');
    const analysisResults = document.getElementById('analysisResults');
    
    if (!uploadArea) return;
    
    let selectedFile = null;
    let analysisType = 'summary';
    
    // Analysis type selection
    analysisTypeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            analysisTypeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            analysisType = this.getAttribute('data-type');
        });
    });
    
    // Click to upload
    uploadArea.addEventListener('click', () => fileInput?.click());
    
    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileUpload(files[0]);
        }
    });
    
    // File input change
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                handleFileUpload(this.files[0]);
            }
        });
    }
    
    // Remove file
    if (removeFileBtn) {
        removeFileBtn.addEventListener('click', () => {
            selectedFile = null;
            if (uploadedFile) uploadedFile.style.display = 'none';
            if (uploadArea) uploadArea.style.display = 'block';
            if (fileInput) fileInput.value = '';
        });
    }
    
    // Analyze data
    if (analyzeBtn) {
        analyzeBtn.addEventListener('click', async function() {
            if (!selectedFile) {
                showToast('لطفاً یک فایل آپلود کنید', 'error');
                return;
            }
            
            // Show loading state
            this.classList.add('loading');
            this.disabled = true;
            
            if (analysisResults) {
                analysisResults.innerHTML = `
                    <div class="analyzing-state">
                        <div class="analyzing-animation">
                            <i class="fas fa-chart-pie fa-spin"></i>
                        </div>
                        <p>در حال تحلیل داده‌ها...</p>
                        <span>نوع تحلیل: ${getAnalysisTypeName(analysisType)}</span>
                    </div>
                `;
            }
            
            // Simulate analysis
            await sleep(3000 + Math.random() * 2000);
            
            // Display results
            displayAnalysisResults(analysisType);
            
            // Reset button
            this.classList.remove('loading');
            this.disabled = false;
            
            showToast('تحلیل با موفقیت انجام شد!', 'success');
        });
    }
    
    function handleFileUpload(file) {
        const allowedTypes = ['.csv', '.xlsx', '.json', '.txt'];
        const extension = '.' + file.name.split('.').pop().toLowerCase();
        
        if (!allowedTypes.includes(extension)) {
            showToast('فرمت فایل پشتیبانی نمی‌شود', 'error');
            return;
        }
        
        if (file.size > 10 * 1024 * 1024) { // 10MB limit
            showToast('حجم فایل نباید بیشتر از ۱۰ مگابایت باشد', 'error');
            return;
        }
        
        selectedFile = file;
        
        if (uploadArea) uploadArea.style.display = 'none';
        if (uploadedFile) {
            uploadedFile.style.display = 'flex';
            uploadedFile.querySelector('.file-name').textContent = file.name;
        }
        
        showToast('فایل با موفقیت آپلود شد', 'success');
    }
    
    function getAnalysisTypeName(type) {
        const names = {
            'summary': 'خلاصه آماری',
            'trends': 'تحلیل روند',
            'correlation': 'همبستگی',
            'prediction': 'پیش‌بینی'
        };
        return names[type] || type;
    }
}

function displayAnalysisResults(type) {
    const analysisResults = document.getElementById('analysisResults');
    if (!analysisResults) return;
    
    const results = {
        summary: `
            <div class="analysis-result-card">
                <h4><i class="fas fa-list-alt"></i> خلاصه آماری</h4>
                <div class="stats-summary">
                    <div class="summary-item">
                        <span class="summary-label">تعداد رکوردها</span>
                        <span class="summary-value">${toPersianNumber(1250)}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">میانگین</span>
                        <span class="summary-value">${toPersianNumber(45.8)}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">انحراف معیار</span>
                        <span class="summary-value">${toPersianNumber(12.3)}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">حداقل</span>
                        <span class="summary-value">${toPersianNumber(10)}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">حداکثر</span>
                        <span class="summary-value">${toPersianNumber(98)}</span>
                    </div>
                </div>
            </div>
        `,
        trends: `
            <div class="analysis-result-card">
                <h4><i class="fas fa-chart-line"></i> تحلیل روند</h4>
                <div class="trend-chart">
                    <div class="chart-placeholder">
                        <svg viewBox="0 0 400 150">
                            <path d="M0,100 Q50,80 100,90 T200,60 T300,40 T400,20" 
                                  stroke="#00ffff" stroke-width="3" fill="none"/>
                            <path d="M0,100 Q50,80 100,90 T200,60 T300,40 T400,20" 
                                  stroke="url(#gradient)" stroke-width="2" fill="rgba(0,255,255,0.1)"/>
                        </svg>
                    </div>
                    <p class="trend-insight">📈 روند صعودی با رشد <strong>${toPersianNumber(23)}٪</strong> در ماه گذشته</p>
                </div>
            </div>
        `
    };
    
    analysisResults.innerHTML = results[type] || results.summary;
}

// ============================================
// TYPING EFFECT
// ============================================
function initTypingEffect() {
    const typingElement = document.getElementById('typingEffect');
    if (!typingElement) return;
    
    let textIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    
    function type() {
        const currentText = TYPING_TEXTS[textIndex];
        
        if (isDeleting) {
            typingElement.textContent = currentText.substring(0, charIndex - 1);
            charIndex--;
        } else {
            typingElement.textContent = currentText.substring(0, charIndex + 1);
            charIndex++;
        }
        
        // Typing complete
        if (!isDeleting && charIndex === currentText.length) {
            setTimeout(() => {
                isDeleting = true;
            }, CONFIG.typingPauseTime);
        }
        
        // Deleting complete
        if (isDeleting && charIndex === 0) {
            isDeleting = false;
            textIndex = (textIndex + 1) % TYPING_TEXTS.length;
        }
        
        const speed = isDeleting ? CONFIG.typingDeleteSpeed : CONFIG.typingSpeed;
        setTimeout(type, speed);
    }
    
    // Start typing after a delay
    setTimeout(type, 1000);
}

// ============================================
// COUNT UP ANIMATION
// ============================================
function initCountUp() {
    const statNumbers = document.querySelectorAll('.stat-number[data-count]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const target = parseFloat(element.getAttribute('data-count'));
                const suffix = element.getAttribute('data-suffix') || '';
                
                animateCount(element, target, suffix);
                observer.unobserve(element);
            }
        });
    }, { threshold: 0.5 });
    
    statNumbers.forEach(stat => observer.observe(stat));
}

function animateCount(element, target, suffix) {
    const duration = 2000;
    const steps = 60;
    const stepDuration = duration / steps;
    const increment = target / steps;
    
    let current = 0;
    
    const timer = setInterval(() => {
        current += increment;
        
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        
        // Format number
        let displayValue;
        if (target >= 1000000) {
            displayValue = (current / 1000000).toFixed(1) + 'M';
        } else if (target >= 1000) {
            displayValue = Math.floor(current / 1000) + 'K';
        } else if (target < 100) {
            displayValue = current.toFixed(1);
        } else {
            displayValue = Math.floor(current);
        }
        
        element.textContent = toPersianNumber(displayValue) + suffix;
    }, stepDuration);
}

// ============================================
// SCROLL ANIMATIONS
// ============================================
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('[data-aos]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.getAttribute('data-aos-delay') || 0;
                
                setTimeout(() => {
                    entry.target.classList.add('aos-animate');
                }, parseInt(delay));
                
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    animatedElements.forEach(el => {
        el.classList.add('aos-init');
        observer.observe(el);
    });
}

// ============================================
// KEYBOARD SHORTCUTS
// ============================================
function initKeyboardShortcuts() {
    document.addEventListener('keydown', (e) => {
        // Ctrl/Cmd + K: Focus search/input
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const chatInput = document.getElementById('chatInput');
            if (chatInput) chatInput.focus();
        }
        
        // Ctrl/Cmd + 1-5: Switch tabs
        if ((e.ctrlKey || e.metaKey) && e.key >= '1' && e.key <= '5') {
            e.preventDefault();
            const tabIndex = parseInt(e.key) - 1;
            const tabs = document.querySelectorAll('.tab-card');
            if (tabs[tabIndex]) tabs[tabIndex].click();
        }
        
        // Escape: Close modals
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal.active');
            modals.forEach(modal => modal.classList.remove('active'));
            
            const fullscreenModal = document.querySelector('.image-fullscreen-modal');
            if (fullscreenModal) fullscreenModal.remove();
        }
        
        // ?: Show shortcuts modal
        if (e.key === '?' && !e.target.matches('input, textarea')) {
            e.preventDefault();
            const modal = document.getElementById('shortcutsModal');
            if (modal) modal.classList.toggle('active');
        }
    });
}

// ============================================
// THEME TOGGLE
// ============================================
function initThemeToggle() {
    const themeToggle = document.getElementById('themeToggle');
    if (!themeToggle) return;
    
    // Check saved theme
    const savedTheme = localStorage.getItem('neural-theme') || 'dark';
    document.body.classList.toggle('light-mode', savedTheme === 'light');
    STATE.isDarkMode = savedTheme === 'dark';
    
    themeToggle.addEventListener('click', () => {
        STATE.isDarkMode = !STATE.isDarkMode;
        document.body.classList.toggle('light-mode', !STATE.isDarkMode);
        localStorage.setItem('neural-theme', STATE.isDarkMode ? 'dark' : 'light');
        
        showToast(STATE.isDarkMode ? 'حالت تاریک فعال شد' : 'حالت روشن فعال شد', 'info');
    });
}

// ============================================
// BACK TO TOP
// ============================================
function initBackToTop() {
    const backToTop = document.getElementById('backToTop');
    if (!backToTop) return;
    
    // Show/hide button based on scroll
    window.addEventListener('scroll', throttle(() => {
        if (window.scrollY > 500) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    }, 100));
    
    // Scroll to top on click
    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// ============================================
// TOOLTIPS
// ============================================
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[title]');
    
    tooltipElements.forEach(el => {
        const title = el.getAttribute('title');
        if (!title) return;
        
        el.removeAttribute('title');
        el.setAttribute('data-tooltip', title);
        
        el.addEventListener('mouseenter', (e) => {
            showTooltip(e.target, title);
        });
        
        el.addEventListener('mouseleave', () => {
            hideTooltip();
        });
    });
}

function showTooltip(element, text) {
    const tooltip = document.createElement('div');
    tooltip.className = 'custom-tooltip';
    tooltip.textContent = text;
    
    document.body.appendChild(tooltip);
    
    const rect = element.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
    
    setTimeout(() => tooltip.classList.add('visible'), 10);
}

function hideTooltip() {
    const tooltip = document.querySelector('.custom-tooltip');
    if (tooltip) {
        tooltip.classList.remove('visible');
        setTimeout(() => tooltip.remove(), 200);
    }
}

// ============================================
// MODALS
// ============================================
function initModals() {
    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', () => {
            overlay.closest('.modal').classList.remove('active');
        });
    });
    
    // Close modal on close button
    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.modal').classList.remove('active');
        });
    });
}

// ============================================
// TOAST NOTIFICATIONS
// ============================================
function initToast() {
    // Create toast container if not exists
    if (!document.getElementById('toastContainer')) {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }
}

function showToast(message, type = 'info', duration = CONFIG.toastDuration) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-times-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };
    
    toast.innerHTML = `
        <i class="fas ${icons[type] || icons.info}"></i>
        <span>${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    container.appendChild(toast);
    
    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Auto remove
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

// Make showToast globally available
window.showToast = showToast;

// ============================================
// NEWSLETTER FORM
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    const newsletterForm = document.getElementById('newsletterForm');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = newsletterForm.querySelector('input[type="email"]').value;
            
            if (!email) {
                showToast('لطفاً ایمیل خود را وارد کنید', 'error');
                return;
            }
            
            // Simulate API call
            const btn = newsletterForm.querySelector('button');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            await sleep(1500);
            
            showToast('با موفقیت در خبرنامه عضو شدید!', 'success');
            newsletterForm.reset();
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        });
    }
});

// ============================================
// SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const target = document.querySelector(targetId);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ============================================
// PERFORMANCE OPTIMIZATION
// ============================================

// Lazy load images
document.addEventListener('DOMContentLoaded', () => {
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
});

// Reduce motion for users who prefer it
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.style.setProperty('--animation-duration', '0.01ms');
}

// ============================================
// ERROR HANDLING
// ============================================
window.addEventListener('error', (e) => {
    console.error('Neural AI Error:', e.message);
    // In production, send to error tracking service
});

window.addEventListener('unhandledrejection', (e) => {
    console.error('Neural AI Promise Rejection:', e.reason);
});

// ============================================
// CONSOLE BRANDING
// ============================================
console.log(`
%c🧠 Neural AI Playground
%cVersion 2.0.0 | Made with ❤️ in Iran

%c⚡ Performance Tips:
• Use Ctrl+K to focus input
• Use Ctrl+1-5 to switch tabs
• Press ? for shortcuts

`, 
'font-size: 24px; font-weight: bold; color: #00ffff;',
'font-size: 12px; color: #888;',
'font-size: 11px; color: #ff00ff;'
);

// ============================================
// EXPORT FOR MODULES (if needed)
// ============================================
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        showToast,
        formatNumber,
        toPersianNumber,
        generateId
    };
}