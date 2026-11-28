@extends('layouts.app')
@section('title', 'ثبت سفارش طراحی سایت و سئو | شایان وب مستر')
@section('description', 'ثبت سفارش آنلاین طراحی سایت، سئو، طراحی لوگو، گرافیک و مدیریت اینستاگرام در شایان وب مستر.')
@section('robots', 'noindex, follow')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

<style>
    /* فرم ثبت سفارش به سبک نئونی */
    .order-section {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 120px 20px;
        background: var(--bg-primary);
        position: relative;
        overflow: hidden;
    }

    /* افکت پس‌زمینه مثل فرم کانتکت */
    .order-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    .order-container {
        max-width: 1100px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* فرم به سبک کارت‌های لندینگ مثل کانتکت */
    .order-form {
        background: var(--bg-card);
        backdrop-filter: blur(10px);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 55px 50px;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        transition: all 0.4s ease;
    }

    .order-form:hover {
        border-color: var(--accent-cyan);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2), 0 0 0 1px rgba(0, 255, 255, 0.1) inset;
        transform: translateY(-5px);
    }

   


    /* دکمه بازگشت */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        border: none;
        color: white !important;
        font-size: 16px;
        font-weight: 500;
        padding: 10px 25px;
        border-radius: 40px;
        transition: 0.3s;
        margin-bottom: 30px;
        text-decoration: none;
        box-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
    }

    .btn-back:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 255, 255, 0.5);
        color: white;
        text-decoration: none;
        gap: 12px;
    }

    .order-title {
        font-size: 3rem;
        font-weight: 700;
        margin: 15px 0 10px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
        text-align: center;
    }

    .order-subtitle {
        color: var(--text-secondary);
        text-align: center;
        font-size: 1.1rem;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    /* شبکه چک‌باکس‌ها بزرگتر */
    .checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin: 35px 0;
    }

    .checkbox-item {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 16px 20px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
    }

    .checkbox-item:hover {
        border-color: var(--accent-cyan);
        background: rgba(0, 255, 255, 0.05);
        transform: translateX(-8px);
        box-shadow: 0 5px 15px rgba(0, 255, 255, 0.1);
    }

    .checkbox-item input[type="checkbox"] {
        width: 22px;
        height: 22px;
        accent-color: var(--accent-cyan);
        cursor: pointer;
    }

    .checkbox-item label {
        color: var(--text-primary);
        font-size: 1.05rem;
        cursor: pointer;
        margin: 0;
        flex: 1;
        font-weight: 500;
    }

    /* فیلدهای ورودی بزرگتر */
    .input-field {
        width: 100%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 16px 20px;
        color: var(--text-primary);
        font-size: 1.05rem;
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }

    .input-field:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
        background: var(--bg-card);
        transform: scale(1.01);
    }

    .input-field::placeholder {
        color: var(--text-secondary);
        opacity: 0.5;
        font-size: 1rem;
    }

    textarea.input-field {
        resize: vertical;
        min-height: 130px;
    }

    /* دکمه ثبت سفارش بزرگتر */
    .btn-submit {
        width: 100%;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        border: none;
        border-radius: 50px;
        padding: 16px;
        color: white;
        font-size: 1.25rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 15px;
        box-shadow: 0 8px 25px rgba(0, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-submit:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 35px rgba(0, 255, 255, 0.5);
        gap: 15px;
    }

    /* هشدار (alert) به سبک لندینگ */
    .order-alert {
        background: var(--bg-card);
        backdrop-filter: blur(5px);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        color: var(--text-primary);
        max-width: 100%;
        margin: 25px 0;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .order-alert-success {
        border-right: 5px solid var(--accent-green);
    }

    .order-alert-danger {
        border-right: 5px solid #ef4444;
    }

    /* ریسپانسیو */
    @media (max-width: 992px) {
        .order-container {
            max-width: 900px;
        }
        .order-form {
            padding: 45px 40px;
        }
        .order-title {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 768px) {
        .order-section {
            padding: 80px 20px;
        }
        .order-title {
            font-size: 2rem;
        }
        .checkbox-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .order-form {
            padding: 35px 25px;
        }
      
        .btn-back {
            font-size: 14px;
            padding: 8px 20px;
        }
    }

    @media (max-width: 480px) {
      
        .order-title {
            font-size: 1.8rem;
        }
        .order-subtitle {
            font-size: 0.95rem;
        }
        .checkbox-item label {
            font-size: 0.95rem;
        }
        .input-field {
            padding: 14px 16px;
            font-size: 0.95rem;
        }
        .btn-submit {
            padding: 14px;
            font-size: 1.1rem;
        }
    }
</style>

<section class="order-section">
    <div class="order-container">
        
        
        <div  class="order-form" data-aos="fade-up">
            <a href="javascript:history.back()" class="btn-back" style="color: #000 !important;">
                <i class="fas fa-arrow-right" style="color: #000 !important;"></i>
                بازگشت
            </a>
            
            <h1 class="order-title">ثبت سفارش</h1>
            
            @if(session('alert'))
            <div class="order-alert order-alert-{{ session('alert.type') === 'success' ? 'success' : 'danger' }}" data-aos="fade-down">
                <i class="fas {{ session('alert.type') === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
                <span>{{ session('alert.message') }}</span>
            </div>
            @endif
            
            <p class="order-subtitle">شما میتوانید خدمات مورد نظر را از بین گزینه های زیر انتخاب و ثبت کنید</p>
            <p class="order-subtitle">یا در بخش توضیحات خدمات مورد نظر را نوشته و توضیح دهید</p>

            <form action="{{ route('sabtSefaresh') }}" method="POST">
                @csrf
                <div class="checkbox-grid">
                    <div class="checkbox-item">
                        <input type="checkbox" id="logo-design" name="logo_design" value="طراحی لوگو">
                        <label for="logo-design">طراحی لوگو</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="coding" name="coding" value="طراحی وبسایت کدنویسی">
                        <label for="coding">طراحی وبسایت کدنویسی</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="graphic-design" name="graphic_design" value="طراحی گرافیک">
                        <label for="graphic-design">طراحی گرافیک</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="wordpress" name="wordpress" value="طراحی وبسایت وردپرسی">
                        <label for="wordpress">طراحی وبسایت با هوش مصنوعی</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="seo" name="seo" value="خدمات سئو و مدیریت سایت">
                        <label for="seo">خدمات سئو و مدیریت سایت</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="instagram" name="instagram" value="اینستامارکتینگ">
                        <label for="instagram">اینستامارکتینگ</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" id="digital-package" name="digital-package" value="پکیج کامل دیجیتال مارکتینگ">
                        <label for="digital-package">پکیج کامل دیجیتال مارکتینگ</label>
                    </div>
                </div>

                <input type="text" class="input-field" name="presentor_code" placeholder="کد معرف">
                <input required type="text" class="input-field" name="phone" placeholder="شماره تماس">
                <textarea class="input-field" name="describtion" rows="3" placeholder="توضیحات"></textarea>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i>
                    ثبت سفارش
                </button>
            </form>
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