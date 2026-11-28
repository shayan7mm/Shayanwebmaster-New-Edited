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
    /* صفحه پروفایل - سبک نئونی */
    .profile-section {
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
    .profile-section::before {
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
    .profile-container {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* باکس خوش آمدگویی */
    .welcome-box {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 40px;
        text-align: center;
        margin-bottom: 30px;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    }

    .welcome-box:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-5px);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2);
    }

    .welcome-section h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .welcome-section p {
        color: var(--text-secondary);
        font-size: 1rem;
    }

    /* بخش کد معرف */
    .code-wrapper {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 30px;
        text-align: center;
        margin-bottom: 20px;
        transition: all 0.4s ease;
    }

    .code-wrapper:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-3px);
    }

    .code-title {
        color: var(--text-primary);
        font-size: 1.1rem;
        margin-bottom: 15px;
    }

    .code-display {
        display: inline-flex;
        align-items: center;
        gap: 15px;
        background: var(--bg-secondary);
        border: 1px solid var(--accent-cyan);
        border-radius: 50px;
        padding: 12px 25px;
        margin-top: 10px;
    }

    .code-display span {
        color: var(--accent-cyan);
        font-size: 1.3rem;
        font-weight: 600;
        letter-spacing: 2px;
    }

    .copy-btn {
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        border: none;
        padding: 8px 20px;
        border-radius: 30px;
        color: white;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .copy-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0, 255, 255, 0.3);
    }

    /* دکمه تولید کد */
    .generate-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--accent-purple), var(--accent-cyan));
        border: none;
        padding: 12px 35px;
        border-radius: 40px;
        color: white;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        margin-top: 10px;
    }

    .generate-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(138, 43, 226, 0.4);
        gap: 15px;
    }

    /* بخش پیشنهاد */
    .offer-section {
        background: rgba(0, 255, 136, 0.1);
        border: 1px solid var(--accent-green);
        border-radius: var(--radius-md);
        padding: 18px 25px;
        text-align: center;
        margin-bottom: 30px;
    }

    .offer-section p {
        color: var(--accent-green);
        font-size: 0.95rem;
        margin: 0;
    }

    /* دکمه‌های اقدام */
    .button-section {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .collab-btn, .analysis-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        border: none;
        padding: 14px;
        border-radius: 50px;
        color: white;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(0, 255, 255, 0.2);
    }

    .collab-btn:hover, .analysis-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 255, 255, 0.4);
        gap: 15px;
    }

    /* پیام کپی */
    .copy-message {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--accent-green);
        color: white;
        padding: 12px 25px;
        border-radius: 50px;
        font-size: 0.9rem;
        z-index: 1000;
        animation: fadeInUp 0.3s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }

    /* ریسپانسیو */
    @media (max-width: 768px) {
        .profile-section {
            padding: 80px 15px 60px;
        }
        .welcome-box {
            padding: 30px 25px;
        }
        .welcome-section h2 {
            font-size: 1.6rem;
        }
        .code-display span {
            font-size: 1.1rem;
        }
        .copy-btn {
            padding: 6px 15px;
            font-size: 0.8rem;
        }
        .generate-btn {
            padding: 10px 30px;
            font-size: 0.9rem;
        }
        .collab-btn, .analysis-btn {
            padding: 12px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .welcome-section h2 {
            font-size: 1.4rem;
        }
        .code-display {
            flex-direction: column;
            padding: 15px 20px;
        }
        .code-title {
            font-size: 0.9rem;
        }
        .offer-section p {
            font-size: 0.85rem;
        }
    }
</style>

@section('meta')
    <title>پروفایل کاربری | شایان وب مستر</title>
    <meta name="description" content="پروفایل کاربری شما در شایان وب مستر. مشاهده کد معرف، تحلیل کسب و کار و همکاری با ما">
    <meta name="keywords" content="پروفایل, کاربری, کد معرف, شایان وب مستر">
    <meta name="robots" content="index, follow">
@endsection

<section class="profile-section">
    <div class="profile-container" data-aos="fade-up">
        
        <!-- باکس خوش آمدگویی -->
        <div class="welcome-box">
            <div class="welcome-section">
                <i class="fas fa-user-circle" style="font-size: 3rem; color: var(--accent-cyan); margin-bottom: 15px; display: inline-block;"></i>
                <h2>{{ Auth::user()->name }}</h2>
                <p>خوش آمدی</p>
            </div>
        </div>

        <!-- کد معرف -->
        @php
            $hasCode = false;
            $userCode = null;
        @endphp
        
        @foreach ($secondUser as $second)
            @if ($second->user_id == Auth::user()->id)
                @php
                    $hasCode = true;
                    $userCode = $second->code;
                @endphp
                <div class="code-wrapper" data-aos="fade-up" data-aos-delay="100">
                    <p class="code-title">
                        <i class="fas fa-gift"></i>
                        کد معرف شما
                    </p>
                    <div class="code-display">
                        <span>{{ $second->code }}</span>
                        <button class="copy-btn" onclick="copyCode('{{ $second->code }}')">
                            <i class="fas fa-copy"></i>
                            کپی
                        </button>
                    </div>
                </div>
            @endif
        @endforeach

        <!-- تولید کد معرف -->
        @if (!$hasCode)
            <div class="code-wrapper" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-qrcode" style="font-size: 2rem; color: var(--accent-cyan); margin-bottom: 10px; display: inline-block;"></i>
                <h3 style="color: var(--text-primary); margin-bottom: 15px;">تولید کد معرف</h3>
                <a href="{{ route('codeMaking') }}" class="generate-btn">
                    <i class="fas fa-plus-circle"></i>
                    تولید کد
                </a>
            </div>
        @endif

        <!-- بخش پیشنهاد -->
        <div class="offer-section" data-aos="fade-up" data-aos-delay="200">
            <p>
                <i class="fas fa-percent"></i>
                هرکس که با این کد سفارش دهد 15% از مبلغ قرارداد به شما تعلق می‌گیرد
            </p>
        </div>

        <!-- دکمه‌های اقدام -->
        <div class="button-section" data-aos="fade-up" data-aos-delay="300">
            @php
                $hasAnalysis = false;
            @endphp
            @foreach ($question as $item)
                @if ($item->user_id == Auth::user()->id)
                    @php $hasAnalysis = true; @endphp
                @endif
            @endforeach

           @if ($hasAnalysis)
                <a class="collab-btn" href="{{ route('answersPannel') }}" style="color: #000000 !important;">
                    <i class="fas fa-chart-line" style="color: #000000;"></i>
                    مشاهده پاسخ تحلیل
                </a>
            @else
                <a class="collab-btn" href="{{ route('question') }}" style="color: #000000 !important;">
                    <i class="fas fa-rocket" style="color: #000000;"></i>
                    مشاهده پاسخ تحلیل
                </a>
            @endif
            <a href="{{ route('coworking') }}" class="analysis-btn" style="color: #000000 !important;">
                <i class="fas fa-handshake" style="color: #000000;"></i>
                همکاری
            </a>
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

    function copyCode(code) {
        navigator.clipboard.writeText(code)
            .then(() => {
                // نمایش پیام کپی شد
                const message = document.createElement('div');
                message.className = 'copy-message';
                message.innerHTML = '<i class="fas fa-check-circle"></i> کد با موفقیت کپی شد';
                document.body.appendChild(message);
                
                setTimeout(() => {
                    message.remove();
                }, 2000);
            })
            .catch(err => {
                console.error('خطا در کپی:', err);
                const message = document.createElement('div');
                message.className = 'copy-message';
                message.style.background = '#ef4444';
                message.innerHTML = '<i class="fas fa-exclamation-triangle"></i> خطا در کپی';
                document.body.appendChild(message);
                
                setTimeout(() => {
                    message.remove();
                }, 2000);
            });
    }
</script>
@endsection