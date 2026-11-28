@extends('layouts.app')
@section('title', 'تماس با ما | شایان وب مستر')
@section('description', 'راه‌های ارتباط با شایان وب مستر: تلفن، ایمیل، تلگرام و فرم تماس. برای مشاوره طراحی سایت و سئو با ما در ارتباط باشید.')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

<style>
    /* Contact Page Specific Styles */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: var(--spacing-2xl);
        margin-top: var(--spacing-2xl);
    }

    .contact-info-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: var(--spacing-xl);
    }

    .contact-info-item {
        display: flex;
        gap: var(--spacing-md);
        padding: var(--spacing-lg);
        background: var(--bg-secondary);
        border-radius: var(--radius-md);
        margin-bottom: var(--spacing-md);
        transition: var(--transition-base);
    }

    .contact-info-item:hover {
        transform: translateX(-5px);
        border-right: 3px solid var(--accent-cyan);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(0, 255, 255, 0.1);
        border: 2px solid var(--accent-cyan);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: var(--accent-cyan);
        flex-shrink: 0;
    }

    .form-container {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: var(--spacing-2xl);
    }

    .form-group {
        margin-bottom: var(--spacing-lg);
    }

    .form-group label {
        display: block;
        margin-bottom: var(--spacing-sm);
        color: var(--text-primary);
        font-weight: 500;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 16px;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        color: var(--text-primary);
        font-size: 1rem;
        transition: var(--transition-base);
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: var(--accent-cyan);
        box-shadow: 0 0 0 3px rgba(0, 255, 255, 0.1);
    }

    /* استایل مخصوص سلکت باکس */
    .form-group select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300ffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: left 16px center;
        background-size: 16px;
    }

    .form-group select option {
        background: var(--bg-secondary);
        color: var(--text-primary);
        padding: 10px;
    }

    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }

    .alert-success {
        background: rgba(0, 255, 136, 0.1);
        border: 1px solid var(--accent-green);
        color: var(--accent-green);
        padding: 15px;
        border-radius: 8px;
        margin-top: 20px;
        text-align: center;
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        color: #ef4444;
        padding: 15px;
        border-radius: 8px;
        margin-top: 20px;
    }

    .alert-danger ul {
        margin: 0;
        padding-right: 20px;
    }

    .error-message {
        color: #ef4444;
        font-size: 0.85rem;
        margin-top: 5px;
    }

    .footer-social {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 20px;
    }

    .footer-social a {
        width: 40px;
        height: 40px;
        background: rgba(0, 255, 255, 0.1);
        border: 1px solid var(--accent-cyan);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-cyan);
        transition: all 0.3s ease;
    }

    .footer-social a:hover {
        background: var(--accent-cyan);
        color: var(--bg-primary);
        transform: translateY(-3px);
    }

    @media (max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: var(--spacing-lg);
        }

        .form-container {
            padding: var(--spacing-lg);
        }
    }
</style>

<section class="section">
    <div class="container">
        <h1 class="section-title" style="text-align:center; margin: 110px 0 40px;">تماس با شایان وب مستر</h1>
        <div class="contact-grid">
            <!-- Contact Info -->
            <div data-aos="fade-right">
                <div class="contact-info-card">
                    <h3 style="margin-bottom: var(--spacing-lg); color: var(--accent-cyan);">
                        اطلاعات تماس
                    </h3>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">آدرس</h4>
                            <p style="color: var(--text-secondary);">
                                شیراز - فریلنسر
                            </p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">تلفن</h4>
                            <p style="color: var(--text-secondary);">
                                <a href="tel:09179992797" style="color: var(--accent-cyan);">09179992797</a>
                            </p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">ایمیل</h4>
                            <p style="color: var(--text-secondary);">
                                <a href="mailto:moradis742@gmail.com" style="color: var(--accent-cyan);">moradis742@gmail.com</a>
                            </p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 5px;">ساعات کاری</h4>
                            <p style="color: var(--text-secondary);">
                                شنبه تا پنجشنبه: 24 ساعته
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div style="margin-top: var(--spacing-lg); text-align: center;">
                    <h4 style="margin-bottom: var(--spacing-md);">ما را در شبکه‌های اجتماعی دنبال کنید</h4>
                    <div class="footer-social">
                        <a href="https://www.instagram.com/shayan_webmaster"><i class="fab fa-instagram"></i></a>
                        <a href="https://t.me/shayan7mm" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/shayan-moradi-888914333"><i class="fab fa-linkedin"></i></a>
                        <a href="https://github.com/shayan7mm"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div data-aos="fade-left">
                <div class="form-container">
                    <h3 style="margin-bottom: var(--spacing-lg); color: var(--text-primary);">
                        فرم تماس
                    </h3>

                    <form action="{{ route('contactToUs') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">نام و نام خانوادگی *</label>
                            <input type="text" id="name" name="name" placeholder="نام خود را وارد کنید" value="{{ old('name') }}">
                            @error('name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">ایمیل *</label>
                            <input type="email" id="email" name="email" placeholder="example@email.com" value="{{ old('email') }}">
                            @error('email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="PhoneNumber">شماره تماس *</label>
                            <input type="tel" id="PhoneNumber" name="PhoneNumber" placeholder="09123456789" value="{{ old('PhoneNumber') }}">
                            @error('PhoneNumber')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="subject">موضوع *</label>
                            <select id="subject" name="subject">
                                <option value="">انتخاب کنید</option>
                                <option value="web-design" {{ old('subject') == 'web-design' ? 'selected' : '' }}>طراحی وب‌سایت</option>
                                <option value="app-dev" {{ old('subject') == 'app-dev' ? 'selected' : '' }}>توسعه اپلیکیشن</option>
                                <option value="marketing" {{ old('subject') == 'marketing' ? 'selected' : '' }}>دیجیتال مارکتینگ</option>
                                <option value="support" {{ old('subject') == 'support' ? 'selected' : '' }}>پشتیبانی فنی</option>
                                <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>سایر</option>
                            </select>
                            @error('subject')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="message">پیام شما *</label>
                            <textarea id="message" name="message" placeholder="پیام خود را بنویسید...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i>
                            ارسال پیام
                        </button>
                    </form>

                    @if(session('success'))
                        <div class="alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any() && !session('success'))
                        <div class="alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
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