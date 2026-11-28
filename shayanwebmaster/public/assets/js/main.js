/*==============================================
  NeonMatrix Pro - Matrix Background
 * Version: 1.0.0.4
==============================================*/

(function() {
    'use strict';

    /*----------------------------------------------
      1. Preloader
    ----------------------------------------------*/
    window.addEventListener('load', () => {
        const preloader = document.getElementById('preloader');
        if (preloader) {
            setTimeout(() => {
                preloader.classList.add('hidden');
                // اجرای انیمیشن AOS بعد از بارگذاری
                AOS.init({
                    duration: 800,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 100,
                    delay: 100
                });
            }, 500);
        }
    });

    /*----------------------------------------------
      2. Progress Bar
    ----------------------------------------------*/
    const progressBar = document.getElementById('progressBar');
    
    function updateProgressBar() {
        if (!progressBar) return;
        
        const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (scrollTop / scrollHeight) * 100;
        
        progressBar.style.width = scrolled + '%';
    }
    
    window.addEventListener('scroll', updateProgressBar);

    /*----------------------------------------------
      3. Navbar Scroll Effect
    ----------------------------------------------*/
    const navbar = document.getElementById('navbar');
    
    function handleNavbarScroll() {
        if (!navbar) return;
        
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    
    window.addEventListener('scroll', handleNavbarScroll);

    /*----------------------------------------------
    4. Mobile Navigation Toggle + پشتیبانی از زیرمنو
    ----------------------------------------------*/
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });

        // فقط لینک‌هایی که زیرمنو ندارن، منو رو ببندن
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                // اگر لینک داخل یک آیتم با زیرمنو بود → منو رو نبند!
                const parentItem = this.closest('.has-submenu');
                if (parentItem) {
                    // اگر زیرمنو داره → فقط وقتی ببند که روی خود لینک اصلی کلیک شده و زیرمنو باز نباشه
                    if (parentItem.classList.contains('active')) {
                        // کاربر دوباره کلیک کرده → برو به صفحه و منو رو ببند
                        setTimeout(() => {
                            closeMobileMenu();
                        }, 100);
                    }
                    return; // در هر صورت منو رو اینجا نبند
                }

                // اگر زیرمنو نداشت → منو رو عادی ببند
                closeMobileMenu();
            });
        });

        // تابع کمکی برای بستن منو (تمیز و قابل استفاده مجدد)
        function closeMobileMenu() {
            navToggle.classList.remove('active');
            navMenu.classList.remove('active');
            document.body.classList.remove('menu-open');
        }

        // بستن منو با کلیک خارج از آن
        document.addEventListener('click', (e) => {
            if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                closeMobileMenu();
                // بستن همه زیرمنوها
                document.querySelectorAll('.has-submenu.active').forEach(item => {
                    item.classList.remove('active');
                });
            }
        });
    }

    /*----------------------------------------------
      5. Active Navigation Link
    ----------------------------------------------*/
    function setActiveNavLink() {
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        
        window.addEventListener('scroll', () => {
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (window.pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
    }
    
    setActiveNavLink();

    /*----------------------------------------------
      6. Back to Top Button
    ----------------------------------------------*/
    const backToTop = document.getElementById('backToTop');
    
    function handleBackToTop() {
        if (!backToTop) return;
        
        if (window.scrollY > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    }
    
    window.addEventListener('scroll', handleBackToTop);
    
    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /*----------------------------------------------
      7. Theme Toggle (Dark/Light Mode)
    ----------------------------------------------*/
    const themeToggle = document.getElementById('themeToggle');
    const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
    
    // بارگذاری تم ذخیره شده
    const currentTheme = localStorage.getItem('theme') || 
                        (prefersDarkScheme.matches ? 'dark' : 'light');
    
    document.documentElement.setAttribute('data-theme', currentTheme);
    
    if (themeToggle) {
        // تنظیم آیکون اولیه
        updateThemeIcon(currentTheme);
        
        themeToggle.addEventListener('click', () => {
            const theme = document.documentElement.getAttribute('data-theme');
            const newTheme = theme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }
    
    function updateThemeIcon(theme) {
        const icon = themeToggle.querySelector('i');
        if (icon) {
            icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    }

    /*----------------------------------------------
      8. Smooth Scroll for Anchor Links
    ----------------------------------------------*/
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // اگر فقط # باشد، به بالای صفحه برود
            if (href === '#') {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                return;
            }
            
            // اگر المان هدف وجود داشته باشد
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const offsetTop = target.offsetTop - 80; // فاصله از بالا (ارتفاع navbar)
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

    /*----------------------------------------------
      9. Counter Animation
    ----------------------------------------------*/
    /* 9. Counter Animation - نسخه کاملاً اصلاح‌شده 2025 (پشتیبانی از اعشار + فارسی) */
    const counters = document.querySelectorAll('.stat-number');

    const animateCounter = (element) => {
        // استفاده از parseFloat به جای parseInt برای پشتیبانی از اعشار
        const target = parseFloat(element.getAttribute('data-count'));
        const isDecimal = !Number.isInteger(target); // آیا عدد اعشاری است؟
        const duration = 2000; // 2 ثانیه
        const startTime = performance.now();

        const updateCounter = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = easeOutCubic(progress);

            // اگر عدد اعشاری بود → یک رقم اعشار، در غیر این صورت عدد صحیح
            let currentValue = eased * target;
            if (isDecimal) {
                currentValue = currentValue.toFixed(1); // مثلاً 4.8
            } else {
                currentValue = Math.floor(currentValue);
            }

            // تبدیل به فارسی + جداکننده هزارگان
            element.textContent = Number(currentValue).toLocaleString('fa-IR');

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                // نمایش نهایی دقیق (مثلاً 4.8 یا ۲۵۰٬۰۰۰)
                element.textContent = target.toLocaleString('fa-IR', {
                    minimumFractionDigits: isDecimal ? 1 : 0,
                    maximumFractionDigits: isDecimal ? 1 : 0
                });
            }
        };

        requestAnimationFrame(updateCounter);
    };

    // تابع easing نرم
    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    // Intersection Observer
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.animated) {
                entry.target.dataset.animated = 'true';
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));

/*----------------------------------------------
 10 Typing Effect – 
----------------------------------------------*/
/* ==========================================================
   1) تایپ تک‌متنی — بدون حلقه  (data-text)
   ========================================================== */
const startSingleTyping = (el) => {
    const text = el.getAttribute('data-text')?.trim();
    if (!text) return;

    const isDesktop = window.matchMedia('(min-width: 1024px) and (pointer: fine)').matches;
    let i = 0;
    el.textContent = '';

    /* ---------------- موبایل ---------------- */
    if (!isDesktop) {
        const mobileType = () => {
            if (i < text.length) {
                el.textContent += text.charAt(i);
                i++;
                setTimeout(mobileType, 35 + Math.random() * 35); // 35–70ms
            }
        };
        mobileType();
        return;
    }

    /* ---------------- دسکتاپ ---------------- */
    const charsPerBatch = Math.max(5, Math.floor(text.length / 15));
    const delayPerBatch = 15;

    const desktopType = () => {
        if (i < text.length) {
            const end = Math.min(i + charsPerBatch + Math.floor(Math.random() * 2), text.length);
            el.textContent = text.substring(0, end);
            i = end;
            setTimeout(desktopType, delayPerBatch);
        }
    };

    requestAnimationFrame(() => {
        i = 0;
        desktopType();
    });
};

/* شروع تک‌متنی‌ها */
document.querySelectorAll('.typing-effect[data-text]').forEach(el => {
    startSingleTyping(el);
});



/* ==========================================================
   2) تایپ چندمتنی — حلقه‌ای  (data-texts)
   نسخه نهایی + سرعت بهینه موبایل و دسکتاپ
   ========================================================== */
const startLoopTyping = (el) => {
    const texts = JSON.parse(el.getAttribute('data-texts') || '[]');
    if (texts.length === 0) return;

    const isDesktop = window.matchMedia('(min-width: 1024px) and (pointer: fine)').matches;
    let index = 0;

    const typeOne = (text, callback) => {
        el.textContent = '';
        let i = 0;

        /* ---------------- موبایل ---------------- */
        if (!isDesktop) {
            const mobileType = () => {
                if (i < text.length) {
                    el.textContent += text.charAt(i);
                    i++;
                    setTimeout(mobileType, 45 + Math.random() * 40); // 45–85ms
                } else {
                    setTimeout(callback, 900);
                }
            };
            mobileType();
            return;
        }

        /* ---------------- دسکتاپ ---------------- */
        const charsPerBatch = 3 + Math.floor(Math.random() * 2); // 3–5 کاراکتر
        const delayPerBatch = 30 + Math.random() * 10;           // 30–40ms

        const desktopType = () => {
            if (i < text.length) {
                const end = Math.min(i + charsPerBatch, text.length);
                el.textContent = text.substring(0, end);
                i = end;
                setTimeout(desktopType, delayPerBatch);
            } else {
                setTimeout(callback, 800);
            }
        };

        desktopType();
    };

    const playSequence = () => {
        typeOne(texts[index], () => {
            index = (index + 1) % texts.length;
            playSequence();
        });
    };

    if (el.classList.contains('typing-active')) return;
    el.classList.add('typing-active');

    playSequence();
};

/* شروع چندمتنی‌ها */
document.querySelectorAll('.typing-effect[data-texts]').forEach(el => {
    startLoopTyping(el);
});



/* ==========================================================
   3) IntersectionObserver برای فعال شدن هنگام رسیدن به viewport
   ========================================================== */
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {

            const el = entry.target;
            const isSingle = el.hasAttribute('data-text');
            const isLoop = el.hasAttribute('data-texts');

            if (isSingle) startSingleTyping(el);
            else if (isLoop) startLoopTyping(el);

            observer.unobserve(el);
        }
    });
}, {
    threshold: 0,
    rootMargin: '0px 0px -200px 0px',
});

document.querySelectorAll('.typing-effect').forEach(el => {
    // اگر متن داخل المنت وجود داشته باشد، تبدیل به data-text کنیم
    if (!el.hasAttribute('data-text') && !el.hasAttribute('data-texts')) {
        const t = el.textContent.trim();
        if (t) el.setAttribute('data-text', t);
        el.textContent = '';
    }
    observer.observe(el);
});


    /*----------------------------------------------
      11. Form Validation (Contact Page)
    ----------------------------------------------*/
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // دریافت مقادیر
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();
            
            // اعتبارسنجی
            let isValid = true;
            
            if (name === '') {
                showError('name', 'لطفاً نام خود را وارد کنید');
                isValid = false;
            } else {
                removeError('name');
            }
            
            if (email === '') {
                showError('email', 'لطفاً ایمیل خود را وارد کنید');
                isValid = false;
            } else if (!isValidEmail(email)) {
                showError('email', 'ایمیل معتبر نیست');
                isValid = false;
            } else {
                removeError('email');
            }
            
            if (subject === '') {
                showError('subject', 'لطفاً موضوع را وارد کنید');
                isValid = false;
            } else {
                removeError('subject');
            }
            
            if (message === '') {
                showError('message', 'لطفاً پیام خود را وارد کنید');
                isValid = false;
            } else {
                removeError('message');
            }
            
            if (isValid) {
                // نمایش پیام موفقیت
                showSuccessMessage();
                contactForm.reset();
            }
        });
    }
    
    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const formGroup = field.closest('.form-group');
        
        // حذف خطای قبلی
        removeError(fieldId);
        
        // اضافه کردن کلاس خطا
        formGroup.classList.add('error');
        
        // ایجاد المان خطا
        const errorElement = document.createElement('span');
        errorElement.className = 'error-message';
        errorElement.textContent = message;
        
        formGroup.appendChild(errorElement);
    }
    
    function removeError(fieldId) {
        const field = document.getElementById(fieldId);
        const formGroup = field.closest('.form-group');
        
        formGroup.classList.remove('error');
        
        const errorMessage = formGroup.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    }
    
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    function showSuccessMessage() {
        const successMessage = document.createElement('div');
        successMessage.className = 'alert alert-success';
        successMessage.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>موفقیت!</strong><br>
                پیام شما با موفقیت ارسال شد. به زودی با شما تماس خواهیم گرفت.
            </div>
        `;
        
        contactForm.insertAdjacentElement('beforebegin', successMessage);
        
        // حذف پیام بعد از 5 ثانیه
        setTimeout(() => {
            successMessage.style.opacity = '0';
            setTimeout(() => {
                successMessage.remove();
            }, 300);
        }, 5000);
    }

    /*----------------------------------------------
      12. Portfolio Filter (Portfolio Page)
    ----------------------------------------------*/
    const filterButtons = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // حذف کلاس active از همه دکمه‌ها
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            const filter = button.getAttribute('data-filter');
            
            portfolioItems.forEach(item => {
                const category = item.getAttribute('data-category');
                
                if (filter === 'all' || category === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    /*----------------------------------------------
      13. Lazy Loading Images
    ----------------------------------------------*/
    const lazyImages = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    lazyImages.forEach(img => {
        imageObserver.observe(img);
    });

    /*----------------------------------------------
      14. Copy Code Functionality
    ----------------------------------------------*/
    const copyButtons = document.querySelectorAll('.copy-code-btn');
    
    copyButtons.forEach(button => {
        button.addEventListener('click', () => {
            const codeBlock = button.closest('.code-container').querySelector('code');
            const text = codeBlock.textContent;
            
            navigator.clipboard.writeText(text).then(() => {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> کپی شد!';
                button.style.background = 'var(--accent-green)';
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.style.background = '';
                }, 2000);
            }).catch(() => {
                alert('کپی کردن ناموفق بود!');
            });
        });
    });

    /*----------------------------------------------
      15. Modal System
    ----------------------------------------------*/
    const modalTriggers = document.querySelectorAll('[data-modal]');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const modalId = trigger.getAttribute('data-modal');
            const modal = document.getElementById(modalId);
            
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    });
    
    const modalCloses = document.querySelectorAll('.modal-close, .modal-overlay');
    
    modalCloses.forEach(close => {
        close.addEventListener('click', () => {
            const modal = close.closest('.modal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });
    
    // بستن modal با کلید ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const activeModal = document.querySelector('.modal.active');
            if (activeModal) {
                activeModal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    });

    /*----------------------------------------------
      16. Parallax Effect
    ----------------------------------------------*/
    const parallaxElements = document.querySelectorAll('.parallax');
    
    function handleParallax() {
        parallaxElements.forEach(element => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * 0.5;
            element.style.transform = `translate3d(0, ${rate}px, 0)`;
        });
    }
    
    if (parallaxElements.length > 0) {
        window.addEventListener('scroll', handleParallax);
    }

    /*----------------------------------------------
      17. Testimonial Slider (Simple)
    ----------------------------------------------*/
    const testimonialSlider = document.getElementById('testimonialsSlider');
    
    if (testimonialSlider) {
        let currentSlide = 0;
        const slides = testimonialSlider.querySelectorAll('.testimonial-card');
        const totalSlides = slides.length;
        
        // اگر بیشتر از 3 اسلاید داریم، سیستم اسلایدر را فعال کن
        if (totalSlides > 3) {
            // ایجاد دکمه‌های navigation
            const navContainer = document.createElement('div');
            navContainer.className = 'slider-nav';
            
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('button');
                dot.className = i === 0 ? 'slider-dot active' : 'slider-dot';
                dot.addEventListener('click', () => goToSlide(i));
                navContainer.appendChild(dot);
            }
            
            testimonialSlider.parentElement.appendChild(navContainer);
            
            function goToSlide(index) {
                currentSlide = index;
                updateSlider();
            }
            
            function updateSlider() {
                const dots = document.querySelectorAll('.slider-dot');
                
                slides.forEach((slide, index) => {
                    slide.style.display = index === currentSlide ? 'block' : 'none';
                });
                
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });
            }
            
            // Auto slide هر 5 ثانیه
            setInterval(() => {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            }, 5000);
        }
    }

    /*----------------------------------------------
      18. Performance Optimization
    ----------------------------------------------*/
    // Debounce function
    function debounce(func, wait = 10) {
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
    
    // Throttle function
    function throttle(func, limit = 100) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
    
    // استفاده از throttle برای scroll events
    window.addEventListener('scroll', throttle(() => {
        updateProgressBar();
        handleNavbarScroll();
        handleBackToTop();
    }, 100));
    /*==============================================
    زیرمنوی Playground — کاملاً هماهنگ با کد بالا
    ==============================================*/
    document.addEventListener('DOMContentLoaded', function () {
        const playgroundItem = document.querySelector('.has-submenu');
        if (!playgroundItem) return;

        const playgroundLink = playgroundItem.querySelector('.nav-link');

        playgroundLink.addEventListener('click', function (e) {
            if (window.innerWidth > 992) return; // دسکتاپ → عادی

            e.preventDefault();

            const isActive = playgroundItem.classList.contains('active');

            // بستن بقیه زیرمنوها
            document.querySelectorAll('.has-submenu').forEach(item => {
                if (item !== playgroundItem) item.classList.remove('active');
            });

            // باز/بستن این زیرمنو
            playgroundItem.classList.toggle('active');

            // اگر قبلاً باز بود → با کلیک دوم برو به صفحه
            if (isActive) {
                setTimeout(() => {
                    window.location.href = 'playground.html';
                }, 150);
            }
        });
    });
    

})();

