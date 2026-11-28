@extends('layouts.app')

@section('content')
<link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
<link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('css/MoneyMaking.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/aos/aos.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animations.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

<style>
 
</style>

@section('meta')
    <title>همکاری با ما | افزایش درآمد و توسعه کسب و کار</title>
    <meta name="description" content="با ما همکاری کنید و کسب و کار خود را متحول کنید. تحلیل رایگان، مشاوره تخصصی و افزایش درآمد با روش‌های نوین">
    <meta name="keywords" content="همکاری با ما, افزایش درآمد, کسب و کار, تحلیل رایگان, مشاوره آنلاین">
    <meta property="og:title" content="همکاری با ما | افزایش درآمد و توسعه کسب و کار">
    <meta property="og:description" content="با ما همکاری کنید و کسب و کار خود را متحول کنید">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section class="cooperation-section">
    <!-- دکمه بازگشت -->
    <a href="javascript:history.back()" class="back-button" style="text-decoration: none;">
        <i class="fas fa-arrow-right"></i>
    </a>

  

    <!-- عنوان اصلی -->
    <h1 class="money-title" data-aos="fade-down">
        چیکار کنم درآمدم بیشتر شه
    </h1>

    <!-- کارت‌های اصلی -->
    <div class="code-section-container">
        <div class="code-section" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-chart-line" style="font-size: 3rem; color: var(--accent-cyan); margin-bottom: 20px; display: inline-block;"></i>
            <h3>تحلیل رایگان کار شما</h3>
            <p>جهت توصیه برای پیشرفت کسب و کار خود دکمه زیر را بزنید</p>
            <div class="work-btn-container">
                <a href="{{ route('question') }}" class="work-btn">
                    <i class="fas fa-rocket"></i>
                    شروع تحلیل
                </a>
            </div>
        </div>

        <div class="code-section" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-handshake" style="font-size: 3rem; color: var(--accent-purple); margin-bottom: 20px; display: inline-block;"></i>
            <h3>همکاری با ما</h3>
            <p>جهت شروع همکاری با ما و کسب درآمد دکمه زیر را بزنید</p>
            <div class="work-btn-container">
                <a href="{{ route('coworking') }}" class="work-btn">
                    <i class="fas fa-users"></i>
                    شروع همکاری
                </a>
            </div>
        </div>
    </div>

    <!-- بخش ثبت نام -->
    <div class="register-section" data-aos="fade-up" data-aos-delay="300">
        @if (!Auth::user())
            <h3>جهت ثبت نام دکمه زیر را بزنید</h3>
            <p>و به صورت رایگان از مزایای سایت ما استفاده کنید</p>
            <a href="{{ route('register') }}" class="analysis-btn">
                <i class="fas fa-user-plus"></i>
                ثبت نام
            </a>
        @else
            <div class="congrats">
                <i class="fas fa-trophy"></i>
                تبریک! شما قبلا ثبت نام کرده اید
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