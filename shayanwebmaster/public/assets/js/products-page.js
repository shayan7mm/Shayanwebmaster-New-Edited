        // Mobile Menu Toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const mobileMenuClose = document.getElementById('mobileMenuClose');

        function openMobileMenu() {
            mobileMenu.classList.add('active');
            mobileOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        mobileToggle.addEventListener('click', openMobileMenu);
        mobileMenuClose.addEventListener('click', closeMobileMenu);
        mobileOverlay.addEventListener('click', closeMobileMenu);

        // Scroll Animation Observer
        const scrollAnimateElements = document.querySelectorAll('.scroll-animate');
        
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        scrollAnimateElements.forEach(el => {
            scrollObserver.observe(el);
        });

        // Filter Buttons
        const filterBtns = document.querySelectorAll('.filter-btn');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Smooth Scroll for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Header Scroll Effect
        const header = document.querySelector('.header');
        let lastScroll = 0;

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                header.style.background = 'rgba(5, 7, 24, 0.98)';
                header.style.boxShadow = '0 5px 30px rgba(0, 245, 255, 0.1)';
            } else {
                header.style.background = 'rgba(5, 7, 24, 0.9)';
                header.style.boxShadow = 'none';
            }
            
            lastScroll = currentScroll;
        });

        // Testimonial Slider
        const testimonialDots = document.querySelectorAll('.testimonial-dot');
        const testimonials = [
            {
                text: 'قالب NeonMatrix یکی از بهترین قالب‌هایی است که تا به حال استفاده کردم. طراحی خیره‌کننده، کد تمیز و پشتیبانی عالی. به شدت توصیه می‌کنم!',
                name: 'محمد رضایی',
                role: 'توسعه‌دهنده وب',
                avatar: 'م'
            },
            {
                text: 'با NeonMatrix توانستم در کمترین زمان یک وبسایت حرفه‌ای برای استارتاپم بسازم. انیمیشن‌ها و افکت‌ها واقعاً خیره‌کننده هستند!',
                name: 'سارا احمدی',
                role: 'بنیانگذار استارتاپ',
                avatar: 'س'
            },
            {
                text: 'پشتیبانی فوق‌العاده و کیفیت کد بی‌نظیر. این قالب ارزش هر ریالش را دارد. برای پروژه‌های آینده حتماً دوباره استفاده خواهم کرد.',
                name: 'علی محمدی',
                role: 'طراح UI/UX',
                avatar: 'ع'
            }
        ];

        let currentTestimonial = 0;

        function updateTestimonial(index) {
            const testimonialText = document.querySelector('.testimonial-text');
            const authorName = document.querySelector('.author-info h5');
            const authorRole = document.querySelector('.author-info span');
            const authorAvatar = document.querySelector('.author-avatar');

            // Fade out
            testimonialText.style.opacity = '0';
            testimonialText.style.transform = 'translateY(20px)';

            setTimeout(() => {
                testimonialText.textContent = testimonials[index].text;
                authorName.textContent = testimonials[index].name;
                authorRole.textContent = testimonials[index].role;
                authorAvatar.textContent = testimonials[index].avatar;

                // Fade in
                testimonialText.style.opacity = '1';
                testimonialText.style.transform = 'translateY(0)';
            }, 300);

            testimonialDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        testimonialDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentTestimonial = index;
                updateTestimonial(index);
            });
        });

        // Auto-rotate testimonials
        setInterval(() => {
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            updateTestimonial(currentTestimonial);
        }, 5000);

        // Add transition styles for testimonial
        const testimonialText = document.querySelector('.testimonial-text');
        testimonialText.style.transition = 'opacity 0.3s ease, transform 0.3s ease';

        // Typing Effect for Hero
        const typedTextElement = document.querySelector('.typed-text');
        const words = ['NeonMatrix', 'پیشرفته', 'مدرن', 'حرفه‌ای'];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typeSpeed = 100;

        function typeEffect() {
            const currentWord = words[wordIndex];
            
            if (isDeleting) {
                typedTextElement.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
                typeSpeed = 50;
            } else {
                typedTextElement.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
                typeSpeed = 100;
            }

            if (!isDeleting && charIndex === currentWord.length) {
                typeSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                typeSpeed = 500;
            }

            setTimeout(typeEffect, typeSpeed);
        }

        // Start typing effect
        setTimeout(typeEffect, 1000);

        // Counter Animation for Stats
        function animateCounter(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);
            
            function updateCounter() {
                start += increment;
                if (start < target) {
                    element.textContent = Math.floor(start) + '+';
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target + '+';
                }
            }
            
            updateCounter();
        }

        // Observe stats for animation
        const statNumbers = document.querySelectorAll('.stat-number');
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const value = parseInt(target.textContent);
                    if (!isNaN(value) && value > 0) {
                        animateCounter(target, value);
                    }
                    statsObserver.unobserve(target);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(stat => {
            statsObserver.observe(stat);
        });

        // Parallax Effect for Orbs
        document.addEventListener('mousemove', (e) => {
            const orbs = document.querySelectorAll('.orb');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            orbs.forEach((orb, index) => {
                const speed = (index + 1) * 20;
                const xOffset = (x - 0.5) * speed;
                const yOffset = (y - 0.5) * speed;
                orb.style.transform = `translate(${xOffset}px, ${yOffset}px)`;
            });
        });

        // Newsletter Form Submission
        const newsletterForm = document.querySelector('.newsletter-form');
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const input = newsletterForm.querySelector('.newsletter-input');
            const email = input.value.trim();
            
            if (email && isValidEmail(email)) {
                // Show success message
                showNotification('با موفقیت در خبرنامه عضو شدید!', 'success');
                input.value = '';
            } else {
                showNotification('لطفاً یک ایمیل معتبر وارد کنید', 'error');
            }
        });

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // Notification System
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            
            // Add styles
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                padding: 16px 24px;
                background: ${type === 'success' ? 'rgba(0, 255, 153, 0.2)' : 'rgba(255, 0, 100, 0.2)'};
                border: 1px solid ${type === 'success' ? 'var(--accent2)' : 'var(--accent3)'};
                border-radius: 12px;
                color: ${type === 'success' ? 'var(--accent2)' : 'var(--accent3)'};
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
                z-index: 9999;
                animation: slideIn 0.3s ease;
                backdrop-filter: blur(10px);
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Add notification animations
        const notificationStyles = document.createElement('style');
        notificationStyles.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(notificationStyles);

        // Cart Functionality
        let cartItems = [];
        const cartCount = document.querySelector('.cart-count');
        const cartBtn = document.querySelector('.btn-cart');

        function updateCartCount() {
            cartCount.textContent = cartItems.length;
            cartCount.style.transform = 'scale(1.3)';
            setTimeout(() => {
                cartCount.style.transform = 'scale(1)';
            }, 200);
        }

        // Add to cart buttons
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', (e) => {
                if (e.target.tagName !== 'A') {
                    const card = btn.closest('.product-card');
                    const productName = card.querySelector('h1').textContent + ' ' + card.querySelector('h2').textContent;
                    
                    cartItems.push({
                        name: productName,
                        id: Date.now()
                    });
                    
                    updateCartCount();
                    showNotification(`${productName} به سبد خرید اضافه شد`, 'success');
                }
            });
        });

        // Cart Modal
        cartBtn.addEventListener('click', () => {
            if (cartItems.length === 0) {
                showNotification('سبد خرید شما خالی است', 'error');
            } else {
                showCartModal();
            }
        });

        function showCartModal() {
            const modal = document.createElement('div');
            modal.className = 'cart-modal';
            modal.innerHTML = `
                <div class="cart-modal-overlay"></div>
                <div class="cart-modal-content">
                    <div class="cart-modal-header">
                        <h3><i class="fas fa-shopping-cart"></i> سبد خرید</h3>
                        <button class="cart-modal-close"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="cart-modal-body">
                        ${cartItems.map(item => `
                            <div class="cart-item" data-id="${item.id}">
                                <span>${item.name}</span>
                                <button class="remove-item"><i class="fas fa-trash"></i></button>
                            </div>
                        `).join('')}
                    </div>
                    <div class="cart-modal-footer">
                        <button class="btn-primary checkout-btn">
                            <i class="fas fa-credit-card"></i>
                            پرداخت و تکمیل خرید
                        </button>
                    </div>
                </div>
            `;

            // Add modal styles
            const modalStyles = `
                .cart-modal {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    z-index: 10000;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .cart-modal-overlay {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.8);
                    backdrop-filter: blur(5px);
                }
                .cart-modal-content {
                    position: relative;
                    width: 90%;
                    max-width: 500px;
                    background: rgba(10, 20, 40, 0.95);
                    border: 1px solid var(--border-glow);
                    border-radius: 20px;
                    overflow: hidden;
                    animation: modalSlideIn 0.3s ease;
                }
                @keyframes modalSlideIn {
                    from {
                        transform: translateY(-50px);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }
                .cart-modal-header {
                    padding: 20px 25px;
                    border-bottom: 1px solid var(--border-glow);
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }
                .cart-modal-header h3 {
                    color: var(--text-main);
                    font-size: 18px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }
                .cart-modal-header h3 i {
                    color: var(--accent1);
                }
                .cart-modal-close {
                    background: transparent;
                    border: 1px solid var(--accent1);
                    color: var(--accent1);
                    width: 35px;
                    height: 35px;
                    border-radius: 8px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                }
                .cart-modal-close:hover {
                    background: rgba(0, 245, 255, 0.1);
                }
                .cart-modal-body {
                    padding: 20px 25px;
                    max-height: 300px;
                    overflow-y: auto;
                }
                .cart-item {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 15px;
                    background: rgba(0, 245, 255, 0.05);
                    border: 1px solid rgba(0, 245, 255, 0.1);
                    border-radius: 10px;
                    margin-bottom: 10px;
                    color: var(--text-main);
                }
                .remove-item {
                    background: transparent;
                    border: none;
                    color: var(--accent3);
                    cursor: pointer;
                    font-size: 14px;
                    padding: 8px;
                    transition: all 0.3s ease;
                }
                .remove-item:hover {
                    transform: scale(1.2);
                }
                .cart-modal-footer {
                    padding: 20px 25px;
                    border-top: 1px solid var(--border-glow);
                }
                .checkout-btn {
                    width: 100%;
                    justify-content: center;
                }
            `;

            const styleEl = document.createElement('style');
            styleEl.textContent = modalStyles;
            document.head.appendChild(styleEl);

            document.body.appendChild(modal);

            // Close modal
            modal.querySelector('.cart-modal-overlay').addEventListener('click', () => {
                modal.remove();
                styleEl.remove();
            });

            modal.querySelector('.cart-modal-close').addEventListener('click', () => {
                modal.remove();
                styleEl.remove();
            });

            // Remove items
            modal.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', () => {
                    const itemId = parseInt(btn.closest('.cart-item').dataset.id);
                    cartItems = cartItems.filter(item => item.id !== itemId);
                    btn.closest('.cart-item').remove();
                    updateCartCount();
                    
                    if (cartItems.length === 0) {
                        modal.remove();
                        styleEl.remove();
                        showNotification('سبد خرید خالی شد', 'error');
                    }
                });
            });

            // Checkout
            modal.querySelector('.checkout-btn').addEventListener('click', () => {
                showNotification('در حال انتقال به درگاه پرداخت...', 'success');
                setTimeout(() => {
                    modal.remove();
                    styleEl.remove();
                }, 1500);
            });
        }

        // Lazy Loading for Images
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                });
            });

            lazyImages.forEach(img => imageObserver.observe(img));
        }

        // Keyboard Navigation
        document.addEventListener('keydown', (e) => {
            // ESC to close mobile menu
            if (e.key === 'Escape') {
                closeMobileMenu();
            }
        });

        // Preloader (optional)
        window.addEventListener('load', () => {
            document.body.classList.add('loaded');
            
            // Animate hero elements on load
            const heroContent = document.querySelector('.hero-content');
            if (heroContent) {
                heroContent.style.opacity = '0';
                heroContent.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    heroContent.style.transition = 'all 0.8s ease';
                    heroContent.style.opacity = '1';
                    heroContent.style.transform = 'translateY(0)';
                }, 300);
            }
        });

        // Smooth reveal for floating shapes
        const floatingShapes = document.querySelectorAll('.floating-shape');
        floatingShapes.forEach((shape, index) => {
            shape.style.opacity = '0';
            setTimeout(() => {
                shape.style.transition = 'opacity 0.5s ease';
                shape.style.opacity = '0.6';
            }, 500 + (index * 200));
        });

        // Product Card Hover Effects
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                const image = card.querySelector('.product-image');
                if (image) {
                    image.style.transform = 'scale(1.05)';
                }
            });
            
            card.addEventListener('mouseleave', () => {
                const image = card.querySelector('.product-image');
                if (image) {
                    image.style.transform = 'scale(1)';
                }
            });
        });

        // Back to Top Button
        const backToTop = document.createElement('button');
        backToTop.className = 'back-to-top';
        backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
        backToTop.style.cssText = `
            position: fixed;
            bottom: 30px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: var(--gradient-neon);
            border: none;
            border-radius: 50%;
            color: #000;
            font-size: 18px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 25px rgba(0, 245, 255, 0.3);
        `;

        document.body.appendChild(backToTop);

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 500) {
                backToTop.style.opacity = '1';
                backToTop.style.visibility = 'visible';
            } else {
                backToTop.style.opacity = '0';
                backToTop.style.visibility = 'hidden';
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        backToTop.addEventListener('mouseenter', () => {
            backToTop.style.transform = 'translateY(-5px) scale(1.1)';
        });

        backToTop.addEventListener('mouseleave', () => {
            backToTop.style.transform = 'translateY(0) scale(1)';
        });

        console.log('🚀 NeonMatrix Pro - Products Page Loaded Successfully!');
        console.log('© 2025 All Rights Reserved');
