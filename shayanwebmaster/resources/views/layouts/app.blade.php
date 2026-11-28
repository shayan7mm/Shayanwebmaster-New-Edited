<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="dark">

    {{-- SEO: هر صفحه می‌تواند بخش meta را تعریف کند؛ در غیر این صورت مقادیر پیش‌فرض استفاده می‌شود --}}
    @hasSection('meta')
        @yield('meta')
    @else
        <title>@yield('title', 'شایان وب مستر | طراحی سایت، سئو و دیجیتال مارکتینگ')</title>
        <meta name="description" content="@yield('description', 'طراحی و توسعه انواع وبسایت، سئو، طراحی لوگو و دیجیتال مارکتینگ با شایان وب مستر. فروش مجازی کسب و کارت رو به ما بسپار.')">
        <meta property="og:title" content="@yield('title', 'شایان وب مستر | طراحی سایت، سئو و دیجیتال مارکتینگ')">
        <meta property="og:description" content="@yield('description', 'طراحی، توسعه و سئو وبسایت به همراه مشاوره تخصصی با شایان وب مستر')">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:image" content="{{ asset('img/favicon.png') }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="author" content="شایان مرادی">
    <meta property="og:site_name" content="شایان وب مستر">
    <meta property="og:locale" content="fa_IR">

    {{-- Structured data: Organization + WebSite --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => url('/') . '#organization',
                'name' => 'شایان وب مستر',
                'alternateName' => 'ShayanWebMaster',
                'url' => url('/'),
                'logo' => asset('img/favicon.png'),
                'email' => 'moradis742@gmail.com',
                'telephone' => '+989179992797',
                'sameAs' => [
                    'https://www.instagram.com/shayan_webmaster',
                    'https://t.me/shayan7mm',
                    'https://www.linkedin.com/in/shayan-moradi-888914333',
                    'https://github.com/shayan7mm',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'name' => 'شایان وب مستر',
                'url' => url('/'),
                'inLanguage' => 'fa-IR',
                'publisher' => ['@id' => url('/') . '#organization'],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    @stack('schema')

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/favicon.png') }}">
    <meta name="theme-color" content="#0a0a0f">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style-3d-cards.css') }}"> 
    
<style>
    .rayen3d-avatar-circle { 
    opacity: 0;
    top: 15px;
    left: 42%;
    }
</style>
   </head>
<body>

    <!-- ==================== PRELOADER ==================== -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="matrix-loader"></div>
            <h3>ShayanWebMaster</h3>
        </div>
    </div>

    <!-- ==================== MATRIX BACKGROUND ==================== -->
    <canvas id="matrix-bg" class="matrix-background"></canvas>
    <div class="matrix-overlay"></div>

    <!-- ==================== PROGRESS BAR ==================== -->
    <div class="progress-bar" id="progressBar"></div>

    <!-- ==================== BACK TO TOP ==================== -->
    <button class="back-to-top" id="backToTop" aria-label="بازگشت به بالا">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- ==================== NAVIGATION ==================== -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="{{ route('user') }}" class="logo" aria-label="صفحه اصلی شایان وب مستر">
                    <img src="{{ asset('img/favicon.png') }}" alt="لوگوی شایان وب مستر" width="80" height="80">
                  
                </a>
                
                <ul class="nav-menu" id="navMenu">
                    <li><a href="{{ route('user') }}" class="nav-link active">خانه</a></li>
                    <li><a href="{{ route('allNemone') }}" class="nav-link">نمونه کارها</a></li>
                     <li><a href="{{ route('services.all') }}" class="nav-link"> خدمات</a></li>
                    
                    <!-- زیرمنوی Playground -->
                    <li class="nav-item has-submenu">
                        <a href="#" class="nav-link">
                           سایر خدمات
                            <i class="fas fa-chevron-down submenu-arrow"></i>
                        </a>

                        <!-- زیرمنوی Glassmorphism ماتریکسی -->
                        <div class="cyber-submenu">
                            <a href="{{ route('coworking') }}"    class="cyber-item">همکاری باما</a>
                            <a href="{{ route('sefaresh') }}"      class="cyber-item">ثبت سفارش</a>
                            @Auth
                            <a href="#"      class="cyber-item">ثبت نام شده اید</a>
                            @else
                            <a href="{{ route('register') }}"      class="cyber-item">ثبت نام</a>
                            @endif
                            <div class="cyber-divider"></div>
                            <a href="{{ route('customersInfo') }}" class="cyber-item highlight">تحلیل کسب و کار شما</a>
                        </div>
                    </li>
                    <!-- پایان زیرمنو -->

                    <li><a href="{{ route('contact') }}" class="nav-link">ارتباط با ما</a></li>
                    <li><a href="{{ route('blog') }}" class="nav-link">مقالات</a></li>
                    
                    @Auth
                     <li><a href="{{ route('profile') }}" class="nav-link">پروفایل من</a></li>
                    @endif
                </ul>
                
                <div class="nav-actions">
                    @Auth
                    <a href="{{ route('logout') }}" class="btn btn-primary btn-sm">
                      خروج
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                       ورود
                    </a>
                    @endif
                </div>
                
                <button class="nav-toggle" id="navToggle" aria-label="منوی موبایل">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>
        @yield('content')

        <!-- CTA -->
    <section class="cta">
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2 class="cta-title">آینده از همین امروز شروع می‌شود</h2>
                <p class="cta-description">همین حالا رایگان شروع کنید و کسب و کار خودتون رو هوشمند و به روز کنید</p>
                <div class="cta-buttons">
                    <a href="tel:+989179992797" class="btn btn-primary btn-lg">
                        <i class="fas fa-play-circle"></i> تماس
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-white btn-lg">
                        <i class="fas fa-comment-dots"></i> مشاوره سازمانی
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-col" data-aos="fade-up">
                    <div class="footer-logo"><a href="{{ route('user') }}" class="logo" aria-label="صفحه اصلی شایان وب مستر">
                    <img src="{{ asset('img/favicon.png') }}" alt="لوگوی شایان وب مستر" width="80" height="80">
                  
                </a> <span>Shayan <span class="highlight">WebMaster</span></span></div>
                    <p>نسل جدید طراحی وبسایت و دیجیتال مارکتینگ – سریع، دقیق، امن</p>
                    <div class="footer-social">
                        <a href="https://www.instagram.com/shayan_webmaster" target="_blank" rel="noopener" aria-label="اینستاگرام"><i class="fab fa-instagram"></i></a>
                        <a href="https://t.me/shayan7mm" target="_blank" rel="noopener" aria-label="تلگرام"><i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/shayan-moradi-888914333" target="_blank" rel="noopener" aria-label="لینکدین"><i class="fab fa-linkedin"></i></a>
                        <a href="https://github.com/shayan7mm" target="_blank" rel="noopener" aria-label="گیت‌هاب"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="footer-col" data-aos="fade-up" data-aos-delay="200">
                    <h3>صفحات</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('allNemone') }}">نمونه کارها</a></li>
                        <li><a href="{{ route('sefaresh') }}">ثبت سفارش</a></li>
                        <li><a href="{{ route('coworking') }}">همکاری</a></li>
                        <li><a href="{{ route('blog') }}">مقالات</a></li>
                    </ul>
                </div>
                <div class="footer-col" data-aos="fade-up" data-aos-delay="300">
                    <h3>پشتیبانی</h3>
                    <ul class="footer-contact">
                        <li><i class="fas fa-envelope"></i> <a href="mailto:moradis742@gmail.com">moradis742@gmail.com</a></li>
                        <li><i class="fab fa-telegram"></i> @shayan7mm</li>
                        <li><i class="fas fa-phone"></i> <a href="tel:+989179992797">09179992797</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>©  ShayanWebMaster - تمامی حقوق محفوظ است.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script>AOS.init({duration: 1000, once: true});</script>
    <script src="{{ asset('assets/js/matrix-bg4.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>