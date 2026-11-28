<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- SEO Meta Tags -->
    <title>شایان وب مستر | طراحی سایت و برنامه نویسی</title>
    <meta name="description"
        content="فروش مجازیت رو به ما بسپار. طراحی و توسعه انواع وبسایت، سئو، طراحی لوگو و دیجیتال مارکتینگ">
    <meta name="keywords"
        content="طراحی سایت, سئو, دیجیتال مارکتینگ, طراحی لوگو">
    <meta name="author" content="شایان مرادی">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="shayanwebmaster.ir"> <!-- لینک وبسایت -->
    <!-- Open Graph -->
    <meta property="og:title" content="Neural – طراحی وب سایت ، طراحی گرافیک و دیجیتال مارکتینگ">
    <meta property="og:description" content="صفر تا طراحی ، توسعه ، سئو وبسایت به همراه مشاوره تخصصی و آموزش با شایان وب مستر">
    <!-- <meta property="og:image" content="./assets/images/og-neural.jpg"> -->
    <meta property="og:url" content="shayanwebmaster"> <!-- لینک وبسایت -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon1.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon1.png') }}">
    <!-- <link rel="apple-touch-icon" href="./assets/images/apple-touch-icon.png"> -->
    <meta name="theme-color" content="#0a0a0f">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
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
                <a href="{{ route('user') }}" class="logo" >
                    <img src="{{ asset('img/favicon.png') }}" style="height: 80px; width: 80px" >
                  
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
                    <button class="theme-toggle" id="themeToggle" aria-label="تغییر تم">
                        <i class="fas fa-moon"></i>
                    </button>
                    @Auth
                    <a href="{{ route('logout') }}" target="_blank" class="btn btn-primary btn-sm">
                      خروج
                    </a>
                    @else
                    <a href="{{ route('login') }}" target="_blank" class="btn btn-primary btn-sm">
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
                    <a href="tel:09179992797" target="_blank" class="btn btn-primary btn-lg">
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
                    <div class="footer-logo"><a href="{{ route('user') }}" class="logo" >
                    <img src="{{ asset('img/favicon.png') }}" style="height: 80px; width: 80px" >
                  
                </a> <span>Shayan <span class="highlight">WebMaster</span></span></div>
                    <p>نسل جدید طراحی وبسایت و دیجیتال مارکتینگ – سریع، دقیق، امن</p>
                    <div class="footer-social">
                        <a href="https://www.instagram.com/shayan_webmaster"><i class="fab fa-instagram"></i></a>
                        <a href="https://t.me/shayan7mm" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/shayan-moradi-888914333"><i class="fab fa-linkedin"></i></a>
                        <a href="https://github.com/shayan7mm"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="footer-col" data-aos="fade-up" data-aos-delay="200">
                    <h3>صفحات</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('addNemonekar') }}">نمونه کار </a></li>
                        <li><a href="{{ route('sefaresh') }}">ثبت سفارش</a></li>
                        <li><a href="{{ route('coworking') }}">همکاری</a></li>
                        <li><a href="{{ route('blog') }}">مقالات</a></li>
                    </ul>
                </div>
                <div class="footer-col" data-aos="fade-up" data-aos-delay="300">
                    <h3>پشتیبانی</h3>
                    <ul class="footer-contact">
                        <li><i class="fas fa-envelope"></i> moradis742@gmail.com</li>
                        <li><i class="fab fa-telegram"></i> @shayan7mm</li>
                        <li><i class="fas fa-phone"></i> 09179992797</li>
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