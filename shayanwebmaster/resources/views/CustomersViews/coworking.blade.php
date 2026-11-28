@extends('layouts.app')

@section('content')
<link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

<style>
    /* صفحه همکاری - سبک نئونی */
  .coworking-section {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 130px 20px 80px;  /* افزایش فاصله از بالا */
    background: var(--bg-primary);
    position: relative;
    overflow: hidden;
}

    /* افکت پس‌زمینه */
    .coworking-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    /* کانتینر اصلی */
    .coworking-container {
        max-width: 700px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* عنوان اصلی */
    .coworking-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 40px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        text-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
    }

    /* باکس توضیحات */
    .info-section {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 40px;
        margin-bottom: 35px;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    }

    .info-section:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-5px);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2);
    }

    .info-text {
        color: var(--text-secondary);
        font-size: 1.05rem;
        line-height: 1.9;
        text-align: justify;
        margin: 0;
    }

    .info-text i {
        color: var(--accent-cyan);
        margin-left: 8px;
    }

    .highlight {
        color: var(--accent-cyan);
        font-weight: 600;
    }

    .percent {
        color: var(--accent-green);
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* لیست راه‌های ارتباطی */
    .contact-ways {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 25px;
        margin-bottom: 35px;
    }

    .contact-ways-title {
        color: var(--accent-cyan);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 15px;
        text-align: center;
    }

    .contact-ways-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .contact-ways-list li {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-primary);
        font-size: 0.95rem;
        background: var(--bg-card);
        padding: 8px 16px;
        border-radius: 40px;
        border: 1px solid var(--border);
    }

    .contact-ways-list li i {
        color: var(--accent-cyan);
    }

    /* دکمه‌های اقدام */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        background: linear-gradient(135deg, #ffffff, #e0e0e0);
        border: none;
        padding: 14px;
        border-radius: 50px;
        color: #000000 !important;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        gap: 15px;
        background: linear-gradient(135deg, #f0f0f0, #d0d0d0);
        color: #000000 !important;
    }

    .action-btn i {
        color: #000000;
    }

    /* ریسپانسیو */
    @media (max-width: 768px) {
         .coworking-section {
        padding: 150px 15px 60px;  /* فاصله بیشتر برای موبایل */
       }
        .coworking-title {
            font-size: 1.8rem;
            margin-bottom: 30px;
        }
        .info-section {
            padding: 30px 25px;
        }
        .info-text {
            font-size: 0.95rem;
            line-height: 1.8;
        }
        .contact-ways {
            padding: 20px;
        }
        .contact-ways-list li {
            font-size: 0.85rem;
            padding: 6px 12px;
        }
        .action-btn {
            padding: 12px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .coworking-title {
            font-size: 1.5rem;
        }
        .info-section {
            padding: 25px 20px;
        }
        .info-text {
            font-size: 0.85rem;
        }
        .contact-ways-title {
            font-size: 0.95rem;
        }
        .contact-ways-list li {
            font-size: 0.75rem;
            padding: 5px 10px;
        }
        .percent {
            font-size: 0.9rem;
        }
    }
</style>

@section('meta')
    <title>همکاری با ما | کسب درآمد بدون مهارت | شایان وب مستر</title>
    <meta name="description" content="در شایان وب مستر بدون داشتن هیچ مهارتی کسب درآمد کنید. با کد اختصاصی خود از ثبت سفارش‌ها 20% کمیسیون دریافت کنید">
    <meta name="keywords" content="همکاری, کسب درآمد, بدون مهارت, کمیسیون, شایان وب مستر">
    <meta name="author" content="شایان مرادی">
    <meta property="og:title" content="همکاری با ما | کسب درآمد بدون مهارت | شایان وب مستر">
    <meta property="og:description" content="با ما همکاری کنید و بدون مهارت کسب درآمد داشته باشید">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section  class="coworking-section">
    <div class="coworking-container">
        
        <!-- عنوان -->
        <h1 class="coworking-title" data-aos="fade-down">
            <i class="fas fa-handshake"></i>
            پنل همکاری
        </h1>

        <!-- باکس توضیحات -->
        <div class="info-section" data-aos="fade-up" data-aos-delay="100">
            <p class="info-text">
                <i class="fas fa-check-circle"></i>
                شما میتوانید به راحتی بدون داشتن هیچ مهارتی با ما کسب درآمد کنید.<br>
                تنها با داشتن <span class="highlight">کد اختصاصی</span> (که در پروفایل شما قابل دسترسی است) و ثبت سفارش از بخش سفارشات وجه نقد دریافت کنید.<br>
                میزان دریافت شما <span class="percent">15%</span> از مبلغ قرارداد سفارش است که با توجه به تنوع خدمات ما مبلغ قابل توجهی می باشد.<br>
                در صورت وجود هرگونه سوال از بخش ارتباط با ما میتوانید سوال خود را مطرح کنید همچنین از طریق راه های زیر میتوانید با ما در ارتباط باشید.
            </p>
        </div>

        <!-- راه‌های ارتباطی -->
        <div class="contact-ways" data-aos="fade-up" data-aos-delay="200">
            <p class="contact-ways-title">
                <i class="fas fa-phone-alt"></i>
                راه‌های ارتباط با ما
            </p>
           <ul class="contact-ways-list">
    <li>
        <a href="https://t.me/shayan7mm" target="_blank" rel="noopener noreferrer" style="color: var(--text-primary); text-decoration: none; display: flex; align-items: center; gap: 8px;">
            <i class="fab fa-telegram" style="color: var(--accent-cyan);"></i> 
            تلگرام
        </a>
    </li>
    <li>
        <a href="https://www.instagram.com/shayan_webmaster" target="_blank" rel="noopener noreferrer" style="color: var(--text-primary); text-decoration: none; display: flex; align-items: center; gap: 8px;">
            <i class="fab fa-instagram" style="color: var(--accent-cyan);"></i> 
            اینستاگرام
        </a>
    </li>
    <li>
        <a href="mailto:moradis742@gmail.com" style="color: var(--text-primary); text-decoration: none; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-envelope" style="color: var(--accent-cyan);"></i> 
            ایمیل
        </a>
    </li>
    <li>
        <a href="tel:09179992797" style="color: var(--text-primary); text-decoration: none; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-phone" style="color: var(--accent-cyan);"></i> 
            تماس تلفنی
        </a>
    </li>
    <li>
        <a href="https://wa.me/989179992797" target="_blank" rel="noopener noreferrer" style="color: var(--text-primary); text-decoration: none; display: flex; align-items: center; gap: 8px;">
            <i class="fab fa-whatsapp" style="color: #25D366;"></i> 
            واتساپ
        </a>
    </li>
</ul>
        </div>

       
    </div>
</section>

<script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>
@endsection