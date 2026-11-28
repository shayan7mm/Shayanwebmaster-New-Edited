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
    /* صفحه ورود - سبک نئونی */
    .login-section {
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
    .login-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

 

    /* فرم ورود */
    .login-form {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 50px 45px;
        width: 100%;
        max-width: 480px;
        position: relative;
        z-index: 1;
        transition: all 0.4s ease;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    }

    .login-form:hover {
        border-color: var(--accent-cyan);
        box-shadow: 0 25px 50px -15px rgba(0, 255, 255, 0.2), 0 0 0 1px rgba(0, 255, 255, 0.1) inset;
        transform: translateY(-5px);
    }

    /* عنوان فرم */
    .login-title {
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
    .login-input {
        width: 100%;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 16px 20px;
        color: var(--text-primary);
        font-size: 1rem;
        margin-bottom: 22px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .login-input:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
        background: var(--bg-card);
        transform: scale(1.01);
    }

    .login-input::placeholder {
        color: var(--text-secondary);
        opacity: 0.5;
    }

    /* دکمه ورود */
    .login-submit {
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

    .login-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 255, 255, 0.5);
        gap: 15px;
    }

    /* لینک ثبت نام */
    .register-link {
        text-align: center;
        margin-top: 25px;
        color: var(--text-secondary);
        font-size: 0.95rem;
    }

    .register-link a {
        color: var(--accent-cyan);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-right: 5px;
    }

    .register-link a:hover {
        color: var(--accent-purple);
        text-decoration: underline;
    }

    /* خطاها */
    .login-error {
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
        .login-form {
            padding: 35px 25px;
            max-width: 400px;
        }
        .login-title {
            font-size: 1.8rem;
            margin-bottom: 25px;
        }
      
      
        .login-input {
            padding: 14px 18px;
            font-size: 0.95rem;
        }
        .login-submit {
            padding: 14px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .login-form {
            padding: 30px 20px;
            max-width: 340px;
        }
        .login-title {
            font-size: 1.5rem;
        }
       
    }
</style>

@section('meta')
    <title>ورود | شایان وب مستر</title>
    <meta name="description" content="وارد حساب کاربری خود شوید و از خدمات شایان وب مستر استفاده کنید">
    <meta name="keywords" content="ورود, اکانت, شایان وب مستر, لاگین">
    <meta property="og:title" content="ورود | شایان وب مستر">
    <meta property="og:description" content="وارد حساب کاربری خود شوید">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section class="login-section">
   
    <!-- فرم ورود -->
    <div class="login-form" data-aos="fade-up">
        <h2 class="login-title">
            <i class="fas fa-sign-in-alt"></i>
            ورود به حساب
        </h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input name="email" placeholder="ایمیل" required type="email" class="login-input" value="{{ old('email') }}">
            <input name="password" required placeholder="رمز عبور" type="password" class="login-input">

            @if($errors->any())
            <div class="login-error">
                <i class="fas fa-exclamation-triangle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <button type="submit" class="login-submit">
                <i class="fas fa-paper-plane"></i>
                ورود
            </button>
        </form>

        <div class="register-link">
            ثبت نام نکرده اید؟
            <a href="{{ route('register') }}">
                <i class="fas fa-user-plus"></i>
                ثبت نام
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