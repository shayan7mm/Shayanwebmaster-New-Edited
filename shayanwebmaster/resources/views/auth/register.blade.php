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
    /* صفحه ثبت نام - سبک نئونی */
    .register-section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 100px 20px;
        background: var(--bg-primary);
        position: relative;
        overflow: hidden;
    }

    /* افکت پس‌زمینه */
    .register-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    /* فرم ثبت نام */
    .register-form {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 50px 45px;
        width: 100%;
        max-width: 500px;
        position: relative;
        z-index: 1;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    }

    .register-form:hover {
        border-color: var(--accent-cyan);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2), 0 0 0 1px rgba(0, 255, 255, 0.1) inset;
        transform: translateY(-5px);
    }

    /* عنوان فرم */
    .register-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 35px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        text-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
    }

    /* فیلدهای ورودی */
    .register-input {
        width: 100%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 16px 20px;
        color: var(--text-primary);
        font-size: 1rem;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .register-input:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
        background: var(--bg-card);
        transform: scale(1.01);
    }

    .register-input::placeholder {
        color: var(--text-secondary);
        opacity: 0.5;
    }

    /* دکمه ثبت نام */
    .register-submit {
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
        margin-top: 10px;
        box-shadow: 0 8px 25px rgba(0, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .register-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 255, 255, 0.5);
        gap: 15px;
    }

    /* لینک ورود */
    .login-link {
        text-align: center;
        margin-top: 25px;
        color: var(--text-secondary);
        font-size: 0.95rem;
    }

    .login-link a {
        color: var(--accent-cyan);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-right: 5px;
    }

    .login-link a:hover {
        color: var(--accent-purple);
        text-decoration: underline;
    }

    /* خطاها */
    .register-error {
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

    /* لیست خطاها */
    .register-error-list {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        border-radius: var(--radius-md);
        padding: 12px 20px;
        margin-bottom: 20px;
    }

    .register-error-list ul {
        margin: 0;
        padding-right: 20px;
        color: #ef4444;
        font-size: 0.85rem;
    }

    .register-error-list li {
        margin: 5px 0;
    }

    /* ریسپانسیو */
    @media (max-width: 768px) {
        .register-form {
            padding: 35px 25px;
            max-width: 420px;
        }
        .register-title {
            font-size: 1.8rem;
            margin-bottom: 25px;
        }
        .register-input {
            padding: 14px 18px;
            font-size: 0.95rem;
        }
        .register-submit {
            padding: 14px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .register-form {
            padding: 30px 20px;
            max-width: 340px;
        }
        .register-title {
            font-size: 1.5rem;
        }
    }
</style>

@section('meta')
    <title>ثبت نام | شایان وب مستر</title>
    <meta name="description" content="ثبت نام در شایان وب مستر و استفاده از خدمات حرفه‌ای طراحی وب، سئو و دیجیتال مارکتینگ">
    <meta name="keywords" content="ثبت نام, عضویت, شایان وب مستر, اکانت">
    <meta property="og:title" content="ثبت نام | شایان وب مستر">
    <meta property="og:description" content="همین حالا عضو شوید">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section class="register-section">
    <!-- فرم ثبت نام -->
    <div class="register-form" data-aos="fade-up">
        <h2 class="register-title">
            <i class="fas fa-user-plus"></i>
            ثبت نام
        </h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input name="name" placeholder="نام" type="text" class="register-input" value="{{ old('name') }}" required>
            <input name="email" placeholder="ایمیل" type="email" class="register-input" value="{{ old('email') }}" required>
            <input name="password" placeholder="رمز عبور" type="password" class="register-input" required>
            <input name="password_confirmation" placeholder="تایید رمز عبور" type="password" class="register-input" required>

            @if($errors->any())
                <div class="register-error-list">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="register-submit">
                <i class="fas fa-paper-plane"></i>
                ثبت نام
            </button>
        </form>

        <div class="login-link">
            ثبت نام کرده اید؟
            <a href="{{ route('login') }}">
                <i class="fas fa-sign-in-alt"></i>
                ورود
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
</script>
@endsection