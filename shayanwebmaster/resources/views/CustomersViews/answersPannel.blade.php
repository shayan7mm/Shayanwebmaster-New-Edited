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
    /* صفحه نتیجه تحلیل - سبک نئونی */
    .result-section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 100px 20px 80px;
        background: var(--bg-primary);
        position: relative;
        overflow: hidden;
    }

    /* افکت پس‌زمینه */
    .result-section::before {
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
    .result-container {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* عنوان اصلی */
    .result-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        text-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
    }

    /* زیر عنوان */
    .result-subtitle {
        text-align: center;
        font-size: 1.1rem;
        color: var(--text-secondary);
        margin-bottom: 30px;
    }

    /* باکس امتیاز */
    .score-section {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 40px;
        text-align: center;
        margin-bottom: 30px;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    }

    .score-section:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-5px);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2);
    }

    .score-label {
        color: var(--text-secondary);
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .score-value {
        font-size: 4rem;
        font-weight: 700;
        color: var(--accent-cyan);
        text-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        margin: 0;
    }

    .score-max {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-top: 10px;
    }

    /* باکس پاسخ */
    .answer-section {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 35px;
        text-align: center;
        margin-bottom: 30px;
        transition: all 0.4s ease;
    }

    .answer-section:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-3px);
    }

    .answer-text {
        color: var(--text-primary);
        font-size: 1.1rem;
        line-height: 1.8;
        margin: 0;
    }

    .waiting-text {
        color: var(--accent-purple);
        font-size: 1rem;
        line-height: 1.8;
        margin: 0;
    }

    .waiting-icon {
        font-size: 3rem;
        color: var(--accent-purple);
        margin-bottom: 15px;
        display: inline-block;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.1);
            opacity: 0.7;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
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
        .result-section {
            padding: 80px 15px 60px;
        }
        .result-title {
            font-size: 1.8rem;
        }
        .result-subtitle {
            font-size: 0.95rem;
        }
        .score-section {
            padding: 30px 25px;
        }
        .score-value {
            font-size: 3rem;
        }
        .answer-section {
            padding: 25px 20px;
        }
        .answer-text, .waiting-text {
            font-size: 0.95rem;
        }
        .action-btn {
            padding: 12px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .result-title {
            font-size: 1.5rem;
        }
        .score-value {
            font-size: 2.5rem;
        }
        .score-label {
            font-size: 0.85rem;
        }
        .answer-text, .waiting-text {
            font-size: 0.85rem;
        }
    }
</style>

@section('meta')
    <title>نتیجه تحلیل کسب و کار | شایان وب مستر</title>
    <meta name="description" content="نتیجه تحلیل کسب و کار شما. امتیاز و راهکارهای پیشنهادی برای رشد و ارتقاء کسب و کارتان">
    <meta name="keywords" content="نتیجه تحلیل, امتیاز کسب و کار, شایان وب مستر">
    <meta name="author" content="شایان مرادی">
    <meta property="og:title" content="نتیجه تحلیل کسب و کار | شایان وب مستر">
    <meta property="og:description" content="نتیجه تحلیل کسب و کار شما">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section class="result-section">
    <div class="result-container">
        
        <!-- عنوان -->
        <h1 class="result-title" data-aos="fade-down">
            <i class="fas fa-chart-simple"></i>
            نتیجه تحلیل
        </h1>

        <!-- محاسبه امتیاز -->
        @php
            $score = $question->logo + $question->website + $question->phisical_ad + $question->virtual_ad
                    + $question->coaching + $question->seo + $question->instagram + $question->professional_sales;
        @endphp

        <!-- باکس امتیاز -->
        <div class="score-section" data-aos="fade-up" data-aos-delay="100">
            <p class="score-label">
                <i class="fas fa-star"></i>
                امتیاز شما از 100
            </p>
            <p class="score-value">{{ $score }}</p>
            <p class="score-max">
                <i class="fas fa-chart-line"></i>
                با تلاش بیشتر می‌توانید امتیاز خود را افزایش دهید
            </p>
        </div>

        <!-- پاسخ تحلیل -->
        @php
            $hasAnswer = false;
        @endphp
        
        @foreach ($answers as $item)
            @if ($item->question_id == $question->id)
                @php $hasAnswer = true; @endphp
                <div class="answer-section" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-lightbulb" style="font-size: 2rem; color: var(--accent-cyan); margin-bottom: 15px; display: inline-block;"></i>
                    <p class="answer-text">{{ $item->answer }}</p>
                </div>
            @endif
        @endforeach

        @if (!$hasAnswer)
            <div class="answer-section" data-aos="fade-up" data-aos-delay="200">
                <div class="waiting-icon">
                    <i class="fas fa-spinner fa-pulse"></i>
                </div>
                <p class="waiting-text">
                    تیم ما در حال تحلیل کسب و کار شماست.<br>
                    پس از تحلیل کامل نتیجه در همین بخش نمایش داده می‌شود.
                </p>
            </div>
        @endif

       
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