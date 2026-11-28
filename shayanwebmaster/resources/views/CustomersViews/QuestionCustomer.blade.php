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
    /* صفحه تحلیل کسب و کار - سبک نئونی */
    .analysis-section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 100px 20px 80px;
        background: var(--bg-primary);
        position: relative;
        overflow: hidden;
    }

    /* افکت پس‌زمینه */
    .analysis-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    /* کانتینر فرم */
    .analysis-container {
        max-width: 700px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* عنوان اصلی */
    .analysis-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        text-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
    }

    /* توضیحات تخفیف */
    .discount-text {
        text-align: center;
        font-size: 1.1rem;
        color: var(--accent-green);
        margin-bottom: 40px;
        padding: 10px 20px;
        background: rgba(0, 255, 136, 0.1);
        border: 1px solid var(--accent-green);
        border-radius: 50px;
        display: inline-block;
        width: auto;
        margin-left: auto;
        margin-right: auto;
    }

    /* فرم */
    .analysis-form {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 45px 40px;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    }

    .analysis-form:hover {
        border-color: var(--accent-cyan);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2);
    }

    /* گروه فرم */
    .form-group-analysis {
        margin-bottom: 25px;
    }

    .form-group-analysis label {
        display: block;
        margin-bottom: 10px;
        color: var(--text-primary);
        font-weight: 500;
        font-size: 1rem;
    }

    /* استایل سلکت باکس */
    .analysis-select {
        width: 100%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 14px 18px;
        color: var(--text-primary);
        font-size: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300ffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: left 16px center;
        background-size: 16px;
    }

    .analysis-select:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
        background: var(--bg-card);
    }

    .analysis-select option {
        background: var(--bg-secondary);
        color: var(--text-primary);
        padding: 10px;
    }

    /* استایل اینپوت */
    .analysis-input {
        width: 100%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 14px 18px;
        color: var(--text-primary);
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .analysis-input:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
        background: var(--bg-card);
    }

    .analysis-input::placeholder {
        color: var(--text-secondary);
        opacity: 0.5;
    }

    /* استایل تکست اریا */
    .analysis-textarea {
        width: 100%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 14px 18px;
        color: var(--text-primary);
        font-size: 1rem;
        transition: all 0.3s ease;
        resize: vertical;
        min-height: 100px;
        font-family: inherit;
    }

    .analysis-textarea:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
        background: var(--bg-card);
    }

    .analysis-textarea::placeholder {
        color: var(--text-secondary);
        opacity: 0.5;
    }

    /* دکمه ثبت */
    .analysis-submit {
        width: 100%;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        border: none;
        border-radius: 50px;
        padding: 16px;
        color: white;
        font-size: 1.15rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 20px;
        box-shadow: 0 8px 25px rgba(0, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .analysis-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 255, 255, 0.5);
        gap: 15px;
    }

    /* خطاها */
    .analysis-error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        border-radius: var(--radius-md);
        padding: 12px 15px;
        margin-bottom: 20px;
        color: #ef4444;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ریسپانسیو */
    @media (max-width: 768px) {
        .analysis-section {
            padding: 80px 15px 60px;
        }
        .analysis-title {
            font-size: 1.8rem;
        }
        .discount-text {
            font-size: 0.95rem;
            margin-bottom: 30px;
        }
        .analysis-form {
            padding: 30px 25px;
        }
        .form-group-analysis label {
            font-size: 0.9rem;
        }
        .analysis-select,
        .analysis-input,
        .analysis-textarea {
            padding: 12px 15px;
            font-size: 0.9rem;
        }
        .analysis-submit {
            padding: 14px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .analysis-title {
            font-size: 1.5rem;
        }
        .discount-text {
            font-size: 0.85rem;
            padding: 8px 16px;
        }
        .analysis-form {
            padding: 25px 20px;
        }
        .form-group-analysis {
            margin-bottom: 20px;
        }
    }
</style>

@section('meta')
    <title>تحلیل رایگان کسب و کار | شایان وب مستر</title>
    <meta name="description" content="تحلیل رایگان کسب و کار شما توسط متخصصین شایان وب مستر. با پاسخ به چند سوال ساده، کسب و کار خود را متحول کنید">
    <meta name="keywords" content="تحلیل کسب و کار, مشاوره رایگان, توسعه کسب و کار, شایان وب مستر">
    <meta property="og:title" content="تحلیل رایگان کسب و کار | شایان وب مستر">
    <meta property="og:description" content="همین حالا کسب و کار خود را رایگان تحلیل کنید">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section class="analysis-section">
    <div class="analysis-container">
        <h1 class="analysis-title" data-aos="fade-down">
            <i class="fas fa-chart-line"></i>
            تحلیل رایگان کسب و کار شما
        </h1>
        
        <div class="discount-text" data-aos="fade-down" data-aos-delay="100">
            <i class="fas fa-gift"></i>
            برای هر کاربر ۱۵ درصد تخفیف در نظر گرفته شده است
        </div>

        <div class="analysis-form" data-aos="fade-up" data-aos-delay="200">
            <form action="{{ route('answers') }}" method="POST">
                @csrf

                <div class="form-group-analysis">
                    <label for="business-type">
                        <i class="fas fa-briefcase"></i>
                        نوع کسب و کار
                    </label>
                    <select class="analysis-select" required name="business_type" id="business-type">
                        <option value="">انتخاب نشده</option>
                        <option value="خدماتی">کار خدماتی دارم</option>
                        <option value="مدیریت">مدیر کسب و کاری هستم</option>
                        <option value="کار مجازی">کسب و کار مجازی دارم</option>
                        <option value="صاحب فروشگاه">صاحب فروشگاهی هستم</option>
                        <option value="تولید کننده">تولید کننده هستم</option>
                        <option value="سایر">سایر مشاغل</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="website">
                        <i class="fas fa-globe"></i>
                        آیا وبسایت دارم؟
                    </label>
                    <select class="analysis-select" required name="website" id="website">
                        <option value="">انتخاب نشده</option>
                        <option value="20">بله</option>
                        <option value="0">خیر</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="logo">
                        <i class="fas fa-palette"></i>
                        لوگوی اختصاصی دارم؟
                    </label>
                    <select class="analysis-select" required name="logo" id="logo">
                        <option value="">انتخاب نشده</option>
                        <option value="10">لوگوی اختصاصی دارم</option>
                        <option value="5">از لوگوی آماده استفاده می کنم</option>
                        <option value="0">لوگو ندارم</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="instagram">
                        <i class="fab fa-instagram"></i>
                        در اینستاگرام فعالم؟
                    </label>
                    <select class="analysis-select" required name="instagram" id="instagram">
                        <option value="">انتخاب نشده</option>
                        <option value="20">فعالم و پیج حرفه ای و کاملی دارم</option>
                        <option value="10">فالم ولی حرفه ای و مستمر نیست</option>
                        <option value="5">فقط پیج دارم ولی درامدی ازش ندارم</option>
                        <option value="0">فعال نیستم</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="physical-ad">
                        <i class="fas fa-print"></i>
                        تبلیغ فیزیکی دارم؟
                    </label>
                    <select class="analysis-select" required name="phisical_ad" id="physical-ad">
                        <option value="">انتخاب نشده</option>
                        <option value="15">دائما تبلیغات میکنم</option>
                        <option value="10">فقط گاهی تبلیغات میکنم</option>
                        <option value="0">تا حالا تبلیغی انجام ندادم</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="virtual-ad">
                        <i class="fas fa-chart-line"></i>
                        تبلیغ مجازی دارم؟
                    </label>
                    <select class="analysis-select" required name="virtual_ad" id="virtual-ad">
                        <option value="">انتخاب نشده</option>
                        <option value="10">دائما در فضای مجازی تبلیغ میکنم</option>
                        <option value="5">فقط گاهی تبلیغ میکنم</option>
                        <option value="0">اصلا تبلیغ نمیکنم</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="professional-sales">
                        <i class="fas fa-chart-simple"></i>
                        فروش حرفه‌ای بلدم؟
                    </label>
                    <select class="analysis-select" required name="professional_sales" id="professional-sales">
                        <option value="">انتخاب نشده</option>
                        <option value="10">دوره های فروش حرفه ای دیده ام</option>
                        <option value="5">فروش بصورت سنتی را بلدم</option>
                        <option value="0">اطلاعات خاصی درباره فروش ندارم</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="coaching">
                        <i class="fas fa-user-tie"></i>
                        کوچ کسب و کار دارم؟
                    </label>
                    <select class="analysis-select" required name="coaching" id="coaching">
                        <option value="">انتخاب نشده</option>
                        <option value="5">کوچ دائم دارم و مشاوره میگیرم</option>
                        <option value="5">در صورت نیاز مشاوره میگیرم</option>
                        <option value="0">هیچ وقت مشاوره نگرفته ام</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="seo">
                        <i class="fab fa-searchengin"></i>
                        سایتم سئو دارد؟
                    </label>
                    <select class="analysis-select" required name="seo" id="seo">
                        <option value="">انتخاب نشده</option>
                        <option value="10">دائما روی رشد و سئوی سایتم کار میکنم</option>
                        <option value="5">سایت دارم ولی از سئو اطلاعی ندارم</option>
                        <option value="0">اصلا سایتی ندارم</option>
                    </select>
                </div>

                <div class="form-group-analysis">
                    <label for="more-info">
                        <i class="fas fa-info-circle"></i>
                        توضیحات
                    </label>
                    <textarea class="analysis-textarea" name="decribtion" placeholder="توضیحات خود را بنویسید..."></textarea>
                </div>

                <div class="form-group-analysis">
                    <label for="phone">
                        <i class="fas fa-phone"></i>
                        شماره تماس
                    </label>
                    <input class="analysis-input" required type="text" name="phone" placeholder="شماره تماس">
                </div>

                @if($errors->any())
                <div class="analysis-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif

                <button type="submit" class="analysis-submit">
                    <i class="fas fa-paper-plane"></i>
                    ثبت پاسخ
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