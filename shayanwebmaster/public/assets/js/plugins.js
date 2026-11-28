/*==============================================
  NeonMatrix Pro - Matrix Background
 * Version: 1.0.0.4
==============================================
  Description: Complete JavaScript plugins library
==============================================*/

(function(window, document) {
    'use strict';

    /*----------------------------------------------
      1. Smooth Scroll Plugin
    ----------------------------------------------*/
    const SmoothScroll = {
        init: function(options = {}) {
            const defaults = {
                duration: 800,
                offset: 80,
                easing: 'easeInOutCubic'
            };
            
            const settings = { ...defaults, ...options };
            
            const easings = {
                linear: t => t,
                easeInQuad: t => t * t,
                easeOutQuad: t => t * (2 - t),
                easeInOutQuad: t => t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t,
                easeInCubic: t => t * t * t,
                easeOutCubic: t => (--t) * t * t + 1,
                easeInOutCubic: t => t < 0.5 ? 4 * t * t * t : (t - 1) * (2 * t - 2) * (2 * t - 2) + 1
            };
            
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href === '#') return;
                    
                    const target = document.querySelector(href);
                    if (!target) return;
                    
                    e.preventDefault();
                    
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - settings.offset;
                    const startPosition = window.pageYOffset;
                    const distance = targetPosition - startPosition;
                    const startTime = performance.now();
                    
                    function animation(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / settings.duration, 1);
                        const ease = easings[settings.easing](progress);
                        
                        window.scrollTo(0, startPosition + distance * ease);
                        
                        if (progress < 1) {
                            requestAnimationFrame(animation);
                        }
                    }
                    
                    requestAnimationFrame(animation);
                });
            });
        }
    };

    /*----------------------------------------------
      2. Lazy Loading Plugin
    ----------------------------------------------*/
    const LazyLoad = {
        init: function(selector = 'img[data-src], iframe[data-src]') {
            if ('IntersectionObserver' in window) {
                const lazyElements = document.querySelectorAll(selector);
                
                const lazyObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const element = entry.target;
                            const src = element.getAttribute('data-src');
                            
                            if (element.tagName === 'IMG') {
                                element.src = src;
                                element.removeAttribute('data-src');
                                element.classList.add('loaded');
                            } else if (element.tagName === 'IFRAME') {
                                element.src = src;
                                element.removeAttribute('data-src');
                            }
                            
                            observer.unobserve(element);
                        }
                    });
                }, {
                    rootMargin: '50px'
                });
                
                lazyElements.forEach(element => lazyObserver.observe(element));
            } else {
                // Fallback for older browsers
                document.querySelectorAll(selector).forEach(element => {
                    const src = element.getAttribute('data-src');
                    if (src) {
                        element.src = src;
                        element.removeAttribute('data-src');
                    }
                });
            }
        }
    };

    /*----------------------------------------------
      3. Toast Notification System
    ----------------------------------------------*/
    const Toast = {
        container: null,
        
        init: function() {
            if (!this.container) {
                this.container = document.createElement('div');
                this.container.className = 'toast-container';
                this.container.style.cssText = `
                    position: fixed;
                    top: 20px;
                    left: 20px;
                    z-index: 10000;
                    pointer-events: none;
                `;
                document.body.appendChild(this.container);
            }
        },
        
        show: function(message, type = 'info', duration = 3000) {
            this.init();
            
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.style.cssText = `
                background: var(--bg-card);
                color: var(--text-primary);
                padding: 15px 20px;
                margin-bottom: 10px;
                border-radius: var(--radius-md);
                border-right: 4px solid ${this.getColor(type)};
                box-shadow: var(--shadow-lg);
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 300px;
                pointer-events: all;
                animation: slideInLeft 0.3s ease-out;
                backdrop-filter: blur(10px);
            `;
            
            toast.innerHTML = `
                <i class="fas fa-${this.getIcon(type)}" style="color: ${this.getColor(type)}; font-size: 1.2rem;"></i>
                <span style="flex: 1;">${message}</span>
                <button onclick="this.parentElement.remove()" style="background: none; border: none; color: var(--text-dim); cursor: pointer; font-size: 1.2rem;">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            this.container.appendChild(toast);
            
            if (duration > 0) {
                setTimeout(() => {
                    toast.style.animation = 'slideOutLeft 0.3s ease-out';
                    setTimeout(() => toast.remove(), 300);
                }, duration);
            }
            
            return toast;
        },
        
        getIcon: function(type) {
            const icons = {
                success: 'check-circle',
                error: 'times-circle',
                warning: 'exclamation-triangle',
                info: 'info-circle'
            };
            return icons[type] || icons.info;
        },
        
        getColor: function(type) {
            const colors = {
                success: '#00ff88',
                error: '#ef4444',
                warning: '#fbbf24',
                info: '#00ffff'
            };
            return colors[type] || colors.info;
        },
        
        success: function(message, duration) {
            return this.show(message, 'success', duration);
        },
        
        error: function(message, duration) {
            return this.show(message, 'error', duration);
        },
        
        warning: function(message, duration) {
            return this.show(message, 'warning', duration);
        },
        
        info: function(message, duration) {
            return this.show(message, 'info', duration);
        }
    };

    /*----------------------------------------------
      4. Image Lightbox Plugin
    ----------------------------------------------*/
    const Lightbox = {
        currentIndex: 0,
        images: [],
        
        init: function(selector = '[data-lightbox]') {
            this.images = Array.from(document.querySelectorAll(selector));
            
            this.images.forEach((img, index) => {
                img.style.cursor = 'pointer';
                img.addEventListener('click', () => this.open(index));
            });
            
            this.createLightbox();
            this.addEventListeners();
        },
        
        createLightbox: function() {
            const lightbox = document.createElement('div');
            lightbox.id = 'lightbox';
            lightbox.style.cssText = `
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.95);
                z-index: 10000;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            
            lightbox.innerHTML = `
                <button class="lightbox-close" style="position: absolute; top: 20px; left: 20px; width: 50px; height: 50px; background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; color: white; font-size: 1.5rem; cursor: pointer; z-index: 10001; backdrop-filter: blur(10px); transition: all 0.3s;">
                    <i class="fas fa-times"></i>
                </button>
                <button class="lightbox-prev" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); width: 50px; height: 50px; background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; color: white; font-size: 1.5rem; cursor: pointer; backdrop-filter: blur(10px); transition: all 0.3s;">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <button class="lightbox-next" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); width: 50px; height: 50px; background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; color: white; font-size: 1.5rem; cursor: pointer; backdrop-filter: blur(10px); transition: all 0.3s;">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="lightbox-content" style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; padding: 80px 20px;">
                    <img class="lightbox-image" src="" alt="" style="max-width: 90%; max-height: 90%; object-fit: contain; border-radius: 10px; box-shadow: 0 10px 50px rgba(0,0,0,0.5);">
                </div>
                <div class="lightbox-counter" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); color: white; font-size: 1rem; background: rgba(0,0,0,0.5); padding: 10px 20px; border-radius: 20px; backdrop-filter: blur(10px);"></div>
            `;
            
            document.body.appendChild(lightbox);
        },
        
        addEventListeners: function() {
            const lightbox = document.getElementById('lightbox');
            
            lightbox.querySelector('.lightbox-close').addEventListener('click', () => this.close());
            lightbox.querySelector('.lightbox-prev').addEventListener('click', () => this.prev());
            lightbox.querySelector('.lightbox-next').addEventListener('click', () => this.next());
            
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox || e.target.classList.contains('lightbox-content')) {
                    this.close();
                }
            });
            
            document.addEventListener('keydown', (e) => {
                if (lightbox.style.display === 'block') {
                    if (e.key === 'Escape') this.close();
                    if (e.key === 'ArrowLeft') this.next();
                    if (e.key === 'ArrowRight') this.prev();
                }
            });
        },
        
        open: function(index) {
            this.currentIndex = index;
            const lightbox = document.getElementById('lightbox');
            const img = lightbox.querySelector('.lightbox-image');
            
            img.src = this.images[index].src;
            lightbox.style.display = 'block';
            setTimeout(() => lightbox.style.opacity = '1', 10);
            
            this.updateCounter();
            document.body.style.overflow = 'hidden';
        },
        
        close: function() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.opacity = '0';
            setTimeout(() => {
                lightbox.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        },
        
        next: function() {
            this.currentIndex = (this.currentIndex + 1) % this.images.length;
            document.querySelector('.lightbox-image').src = this.images[this.currentIndex].src;
            this.updateCounter();
        },
        
        prev: function() {
            this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            document.querySelector('.lightbox-image').src = this.images[this.currentIndex].src;
            this.updateCounter();
        },
        
        updateCounter: function() {
            document.querySelector('.lightbox-counter').textContent = 
                `${this.currentIndex + 1} / ${this.images.length}`;
        }
    };

    /*----------------------------------------------
      5. Tabs System
    ----------------------------------------------*/
    const Tabs = {
        init: function(selector = '[data-tabs]') {
            document.querySelectorAll(selector).forEach(tabsContainer => {
                const buttons = tabsContainer.querySelectorAll('[data-tab-button]');
                const contents = tabsContainer.querySelectorAll('[data-tab-content]');
                
                buttons.forEach(button => {
                    button.addEventListener('click', () => {
                        const target = button.getAttribute('data-tab-button');
                        
                        // Remove active class from all
                        buttons.forEach(btn => btn.classList.remove('active'));
                        contents.forEach(content => {
                            content.classList.remove('active');
                            content.style.display = 'none';
                        });
                        
                        // Add active class to clicked
                        button.classList.add('active');
                        const targetContent = tabsContainer.querySelector(`[data-tab-content="${target}"]`);
                        if (targetContent) {
                            targetContent.classList.add('active');
                            targetContent.style.display = 'block';
                        }
                    });
                });
                
                // Activate first tab by default
                if (buttons.length > 0) {
                    buttons[0].click();
                }
            });
        }
    };

    /*----------------------------------------------
      6. Accordion Plugin
    ----------------------------------------------*/
    const Accordion = {
        init: function(selector = '[data-accordion]') {
            document.querySelectorAll(selector).forEach(accordion => {
                const items = accordion.querySelectorAll('[data-accordion-item]');
                
                items.forEach(item => {
                    const header = item.querySelector('[data-accordion-header]');
                    const content = item.querySelector('[data-accordion-content]');
                    
                    if (!header || !content) return;
                    
                    // Set initial state
                    if (!item.classList.contains('active')) {
                        content.style.maxHeight = '0';
                        content.style.overflow = 'hidden';
                    }
                    
                    header.addEventListener('click', () => {
                        const isActive = item.classList.contains('active');
                        
                        // Close all items if single mode
                        if (accordion.hasAttribute('data-single')) {
                            items.forEach(otherItem => {
                                if (otherItem !== item) {
                                    otherItem.classList.remove('active');
                                    const otherContent = otherItem.querySelector('[data-accordion-content]');
                                    if (otherContent) {
                                        otherContent.style.maxHeight = '0';
                                    }
                                }
                            });
                        }
                        
                        // Toggle current item
                        if (isActive) {
                            item.classList.remove('active');
                            content.style.maxHeight = '0';
                        } else {
                            item.classList.add('active');
                            content.style.maxHeight = content.scrollHeight + 'px';
                        }
                    });
                });
            });
        }
    };

    /*----------------------------------------------
      7. Tooltip Plugin
    ----------------------------------------------*/
    const Tooltip = {
        init: function(selector = '[data-tooltip]') {
            document.querySelectorAll(selector).forEach(element => {
                const text = element.getAttribute('data-tooltip');
                const position = element.getAttribute('data-tooltip-position') || 'top';
                
                element.addEventListener('mouseenter', (e) => {
                    this.show(e.target, text, position);
                });
                
                element.addEventListener('mouseleave', () => {
                    this.hide();
                });
            });
        },
        
        show: function(element, text, position) {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip-custom';
            tooltip.textContent = text;
            tooltip.style.cssText = `
                position: absolute;
                background: rgba(0, 0, 0, 0.9);
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 0.85rem;
                z-index: 10000;
                pointer-events: none;
                white-space: nowrap;
                backdrop-filter: blur(10px);
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = element.getBoundingClientRect();
            const tooltipRect = tooltip.getBoundingClientRect();
            
            let top, left;
            
            switch(position) {
                case 'top':
                    top = rect.top - tooltipRect.height - 8;
                    left = rect.left + (rect.width - tooltipRect.width) / 2;
                    break;
                case 'bottom':
                    top = rect.bottom + 8;
                    left = rect.left + (rect.width - tooltipRect.width) / 2;
                    break;
                case 'left':
                    top = rect.top + (rect.height - tooltipRect.height) / 2;
                    left = rect.left - tooltipRect.width - 8;
                    break;
                case 'right':
                    top = rect.top + (rect.height - tooltipRect.height) / 2;
                    left = rect.right + 8;
                    break;
            }
            
            tooltip.style.top = top + window.scrollY + 'px';
            tooltip.style.left = left + window.scrollX + 'px';
        },
        
        hide: function() {
            const tooltip = document.querySelector('.tooltip-custom');
            if (tooltip) tooltip.remove();
        }
    };

    /*----------------------------------------------
      8. Countdown Timer
    ----------------------------------------------*/
    const Countdown = {
        init: function(selector, targetDate) {
            const element = document.querySelector(selector);
            if (!element) return;
            
            const update = () => {
                const now = new Date().getTime();
                const distance = new Date(targetDate).getTime() - now;
                
                if (distance < 0) {
                    element.innerHTML = '<span>زمان به پایان رسید!</span>';
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                element.innerHTML = `
                    <div class="countdown-item">
                        <span class="countdown-value">${days}</span>
                        <span class="countdown-label">روز</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${hours}</span>
                        <span class="countdown-label">ساعت</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${minutes}</span>
                        <span class="countdown-label">دقیقه</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${seconds}</span>
                        <span class="countdown-label">ثانیه</span>
                    </div>
                `;
            };
            
            update();
            setInterval(update, 1000);
        }
    };

    /*----------------------------------------------
      9. Parallax Scroll Effect
    ----------------------------------------------*/
    const Parallax = {
        init: function(selector = '[data-parallax]') {
            const elements = document.querySelectorAll(selector);
            
            if (elements.length === 0) return;
            
            const handleScroll = () => {
                elements.forEach(element => {
                    const speed = parseFloat(element.getAttribute('data-parallax')) || 0.5;
                    const rect = element.getBoundingClientRect();
                    const scrolled = window.pageYOffset;
                    const rate = scrolled * speed;
                    
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        element.style.transform = `translate3d(0, ${rate}px, 0)`;
                    }
                });
            };
            
            window.addEventListener('scroll', this.throttle(handleScroll, 10));
        },
        
        throttle: function(func, limit) {
            let inThrottle;
            return function() {
                const args = arguments;
                const context = this;
                if (!inThrottle) {
                    func.apply(context, args);
                    inThrottle = true;
                    setTimeout(() => inThrottle = false, limit);
                }
            };
        }
    };

    /*----------------------------------------------
      10. Scroll Spy
    ----------------------------------------------*/
    const ScrollSpy = {
        init: function(options = {}) {
            const defaults = {
                sectionSelector: 'section[id]',
                navSelector: '.nav-link',
                offset: 100
            };
            
            const settings = { ...defaults, ...options };
            const sections = document.querySelectorAll(settings.sectionSelector);
            const navLinks = document.querySelectorAll(settings.navSelector);
            
            const handleScroll = () => {
                let current = '';
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (window.pageYOffset >= sectionTop - settings.offset) {
                        current = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${current}`) {
                        link.classList.add('active');
                    }
                });
            };
            
            window.addEventListener('scroll', this.throttle(handleScroll, 100));
            handleScroll(); // Initial call
        },
        
        throttle: function(func, limit) {
            let inThrottle;
            return function() {
                const args = arguments;
                const context = this;
                if (!inThrottle) {
                    func.apply(context, args);
                    inThrottle = true;
                    setTimeout(() => inThrottle = false, limit);
                }
            };
        }
    };

    /*----------------------------------------------
      11. Copy to Clipboard
    ----------------------------------------------*/
    const CopyToClipboard = {
        init: function(selector = '[data-copy]') {
            document.querySelectorAll(selector).forEach(button => {
                button.addEventListener('click', () => {
                    const target = button.getAttribute('data-copy');
                    const textToCopy = document.querySelector(target)?.textContent || button.getAttribute('data-copy-text');
                    
                    if (!textToCopy) return;
                    
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        const originalText = button.innerHTML;
                        button.innerHTML = '<i class="fas fa-check"></i> کپی شد!';
                        button.style.background = 'var(--accent-green)';
                        
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.style.background = '';
                        }, 2000);
                        
                        if (window.Toast) {
                            Toast.success('متن کپی شد!');
                        }
                    }).catch(() => {
                        if (window.Toast) {
                            Toast.error('کپی کردن ناموفق بود!');
                        }
                    });
                });
            });
        }
    };

    /*----------------------------------------------
      12. Form Validator
    ----------------------------------------------*/
    const FormValidator = {
        init: function(formSelector) {
            const form = document.querySelector(formSelector);
            if (!form) return;
            
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                
                if (this.validate(form)) {
                    // Form is valid
                    if (window.Toast) {
                        Toast.success('فرم با موفقیت ارسال شد!');
                    }
                    // You can submit form here
                    // form.submit();
                }
            });
            
            // Real-time validation
            form.querySelectorAll('input, textarea, select').forEach(field => {
                field.addEventListener('blur', () => {
                    this.validateField(field);
                });
            });
        },
        
        validate: function(form) {
            let isValid = true;
            const fields = form.querySelectorAll('input, textarea, select');
            
            fields.forEach(field => {
                if (!this.validateField(field)) {
                    isValid = false;
                }
            });
            
            return isValid;
        },
        
        validateField: function(field) {
            const value = field.value.trim();
            const type = field.type;
            const required = field.hasAttribute('required');
            
            // Remove previous error
            this.removeError(field);
            
            // Required validation
            if (required && !value) {
                this.showError(field, 'این فیلد الزامی است');
                return false;
            }
            
            // Email validation
            if (type === 'email' && value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    this.showError(field, 'ایمیل معتبر نیست');
                    return false;
                }
            }
            
            // Phone validation
            if (field.getAttribute('pattern') && value) {
                const pattern = new RegExp(field.getAttribute('pattern'));
                if (!pattern.test(value)) {
                    this.showError(field, field.getAttribute('data-error-message') || 'فرمت صحیح نیست');
                    return false;
                }
            }
            
            // Min length
            const minLength = field.getAttribute('minlength');
            if (minLength && value.length < minLength) {
                this.showError(field, `حداقل ${minLength} کاراکتر وارد کنید`);
                return false;
            }
            
            return true;
        },
        
        showError: function(field, message) {
            const formGroup = field.closest('.form-group') || field.parentElement;
            formGroup.classList.add('error');
            
            const errorElement = document.createElement('span');
            errorElement.className = 'error-message';
            errorElement.textContent = message;
            errorElement.style.cssText = `
                color: #ef4444;
                font-size: 0.85rem;
                margin-top: 5px;
                display: block;
            `;
            
            formGroup.appendChild(errorElement);
        },
        
        removeError: function(field) {
            const formGroup = field.closest('.form-group') || field.parentElement;
            formGroup.classList.remove('error');
            
            const errorMessage = formGroup.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.remove();
            }
        }
    };

    /*----------------------------------------------
      13. Infinite Scroll
    ----------------------------------------------*/
    const InfiniteScroll = {
        init: function(options = {}) {
            const defaults = {
                container: '.content-container',
                loader: '.loader',
                threshold: 200,
                callback: null
            };
            
            const settings = { ...defaults, ...options };
            const container = document.querySelector(settings.container);
            const loader = document.querySelector(settings.loader);
            
            if (!container) return;
            
            let loading = false;
            
            const handleScroll = () => {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight;
                const clientHeight = document.documentElement.clientHeight;
                
                if (scrollTop + clientHeight >= scrollHeight - settings.threshold && !loading) {
                    loading = true;
                    
                    if (loader) {
                        loader.style.display = 'block';
                    }
                    
                    if (settings.callback && typeof settings.callback === 'function') {
                        settings.callback(() => {
                            loading = false;
                            if (loader) {
                                loader.style.display = 'none';
                            }
                        });
                    }
                }
            };
            
            window.addEventListener('scroll', handleScroll);
        }
    };

    /*----------------------------------------------
      14. Reading Progress Bar
    ----------------------------------------------*/
    const ReadingProgress = {
        init: function(selector = '#readingProgress') {
            const progressBar = document.querySelector(selector);
            if (!progressBar) return;
            
            const updateProgress = () => {
                const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const progress = (scrollTop / scrollHeight) * 100;
                
                progressBar.style.width = progress + '%';
            };
            
            window.addEventListener('scroll', updateProgress);
            updateProgress();
        }
    };

    /*----------------------------------------------
      15. Search Filter
    ----------------------------------------------*/
    const SearchFilter = {
        init: function(options = {}) {
            const defaults = {
                searchInput: '[data-search]',
                searchTarget: '[data-search-item]',
                noResults: '[data-no-results]'
            };
            
            const settings = { ...defaults, ...options };
            const searchInput = document.querySelector(settings.searchInput);
            
            if (!searchInput) return;
            
            searchInput.addEventListener('input', (e) => {
                const searchTerm = e.target.value.toLowerCase();
                const items = document.querySelectorAll(settings.searchTarget);
                const noResults = document.querySelector(settings.noResults);
                let hasResults = false;
                
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    
                    if (text.includes(searchTerm)) {
                        item.style.display = '';
                        hasResults = true;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                if (noResults) {
                    noResults.style.display = hasResults ? 'none' : 'block';
                }
            });
        }
    };

    /*----------------------------------------------
      16. Typing Effect
    ----------------------------------------------*/
    const TypingEffect = {
        init: function(selector, options = {}) {
            const element = document.querySelector(selector);
            if (!element) return;
            
            const defaults = {
                strings: [],
                speed: 100,
                backSpeed: 50,
                loop: true,
                showCursor: true
            };
            
            const settings = { ...defaults, ...options };
            let stringIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            
            if (settings.showCursor) {
                element.style.borderLeft = '2px solid var(--accent-cyan)';
                element.style.paddingLeft = '5px';
            }
            
            const type = () => {
                const currentString = settings.strings[stringIndex];
                
                if (isDeleting) {
                    element.textContent = currentString.substring(0, charIndex - 1);
                    charIndex--;
                } else {
                    element.textContent = currentString.substring(0, charIndex + 1);
                    charIndex++;
                }
                
                let speed = settings.speed;
                
                if (isDeleting) {
                    speed = settings.backSpeed;
                }
                
                if (!isDeleting && charIndex === currentString.length) {
                    speed = 2000;
                    isDeleting = true;
                } else if (isDeleting && charIndex === 0) {
                    isDeleting = false;
                    stringIndex++;
                    if (stringIndex >= settings.strings.length) {
                        if (settings.loop) {
                            stringIndex = 0;
                        } else {
                            return;
                        }
                    }
                    speed = 500;
                }
                
                setTimeout(type, speed);
            };
            
            type();
        }
    };

    /*----------------------------------------------
      17. Export Plugins to Window
    ----------------------------------------------*/
    window.NeonMatrix = {
        SmoothScroll,
        LazyLoad,
        Toast,
        Lightbox,
        Tabs,
        Accordion,
        Tooltip,
        Countdown,
        Parallax,
        ScrollSpy,
        CopyToClipboard,
        FormValidator,
        InfiniteScroll,
        ReadingProgress,
        SearchFilter,
        TypingEffect
    };

    // Auto-initialize common plugins
    document.addEventListener('DOMContentLoaded', () => {
        // Auto-init smooth scroll
        if (document.querySelector('a[href^="#"]')) {
            SmoothScroll.init();
        }
        
        // Auto-init lazy loading
        if (document.querySelector('img[data-src], iframe[data-src]')) {
            LazyLoad.init();
        }
        
        // Auto-init tabs
        if (document.querySelector('[data-tabs]')) {
            Tabs.init();
        }
        
        // Auto-init accordion
        if (document.querySelector('[data-accordion]')) {
            Accordion.init();
        }
        
        // Auto-init tooltip
        if (document.querySelector('[data-tooltip]')) {
            Tooltip.init();
        }
        
        // Auto-init copy to clipboard
        if (document.querySelector('[data-copy]')) {
            CopyToClipboard.init();
        }
        
        // Auto-init reading progress
        if (document.querySelector('#readingProgress')) {
            ReadingProgress.init();
        }
    });

})(window, document);

/*==============================================
  END OF PLUGINS
==============================================*/