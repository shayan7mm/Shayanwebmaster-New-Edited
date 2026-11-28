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
    /* صفحه وبلاگ - سبک نئونی */
    .blog-section {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 130px 20px 80px;
        background: var(--bg-primary);
        position: relative;
        overflow: hidden;
    }

    /* افکت پس‌زمینه */
    .blog-section::before {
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
    .blog-container {
        max-width: 900px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* عنوان صفحه */
    .blog-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .blog-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
    }

    .blog-subtitle {
        color: var(--text-secondary);
        font-size: 1rem;
    }

    /* کارت‌های وبلاگ */
    .blog-card {
        background: var(--bg-card);
        backdrop-filter: blur(10px);
        border-radius: var(--radius-lg);
        padding: 30px;
        margin-bottom: 25px;
        transition: all 0.4s ease;
        border: 1px solid var(--border);
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        position: relative;
        overflow: hidden;
    }

    .blog-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--accent-cyan), transparent);
        transform: translateX(-100%);
        transition: transform 0.6s ease;
    }

    .blog-card:hover::before {
        transform: translateX(100%);
    }

    .blog-card:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-5px);
        box-shadow: 0 30px 60px -15px rgba(0, 255, 255, 0.2);
    }

    /* هدر کارت */
    .blog-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .blog-card-image {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--accent-cyan);
        transition: all 0.3s ease;
        background: var(--bg-secondary);
    }

    .blog-card:hover .blog-card-image {
        transform: scale(0.95);
        border-color: var(--accent-purple);
    }

    .blog-card-title {
        flex: 1;
    }

    .blog-card-title a {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--text-primary);
        text-decoration: none;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #fff, #ddd);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .blog-card-title a:hover {
        background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* آدرس */
    .blog-card-url {
        color: var(--text-secondary);
        font-size: 0.85rem;
        margin-bottom: 12px;
        background: var(--bg-secondary);
        padding: 5px 12px;
        border-radius: 30px;
        display: inline-block;
        border: 1px solid var(--border);
        direction: ltr;
        text-align: left;
    }

    /* تاریخ */
    .blog-card-date {
        color: var(--accent-cyan);
        font-size: 0.85rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* توضیحات */
    .blog-card-meta {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.7;
        border-top: 1px dashed var(--border);
        padding-top: 15px;
        margin-top: 5px;
    }

    /* بدون مطلب */
    .no-posts {
        text-align: center;
        padding: 60px 20px;
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
    }

    .no-posts i {
        font-size: 4rem;
        color: var(--accent-cyan);
        margin-bottom: 20px;
        display: inline-block;
    }

    .no-posts p {
        color: var(--text-secondary);
        font-size: 1.1rem;
    }

    /* ریسپانسیو */
    @media (max-width: 768px) {
        .blog-section {
            padding: 140px 15px 60px;
        }
        .blog-title {
            font-size: 1.8rem;
        }
        .blog-subtitle {
            font-size: 0.9rem;
        }
        .blog-card {
            padding: 20px;
        }
        .blog-card-header {
            gap: 10px;
        }
        .blog-card-image {
            width: 50px;
            height: 50px;
        }
        .blog-card-title a {
            font-size: 1.2rem;
        }
        .blog-card-url {
            font-size: 0.75rem;
        }
        .blog-card-meta {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .blog-section {
            padding: 160px 15px 60px;
        }
        .blog-title {
            font-size: 1.5rem;
        }
        .blog-card-header {
            flex-direction: column;
            align-items: flex-start;
            text-align: center;
        }
        .blog-card-image {
            width: 55px;
            height: 55px;
            margin: 0 auto;
        }
        .blog-card-title a {
            font-size: 1.1rem;
            display: block;
            text-align: center;
        }
        .blog-card-url {
            font-size: 0.7rem;
            word-break: break-all;
            text-align: center;
            display: block;
        }
        .blog-card-date {
            justify-content: center;
        }
        .blog-card-meta {
            font-size: 0.8rem;
            text-align: justify;
        }
    }
</style>

@section('meta')
    <title>وبلاگ | شایان وب مستر</title>
    <meta name="description" content="آخرین اخبار و اطلاعات درباره برنامه نویسی و دیجیتال مارکتینگ. دانش خود را در این زمینه بروز کنید">
    <meta name="keywords" content="وبلاگ, برنامه نویسی, دیجیتال مارکتینگ, سئو, طراحی سایت">
    <meta name="author" content="شایان مرادی">
    <meta property="og:title" content="وبلاگ | شایان وب مستر">
    <meta property="og:description" content="آخرین مطالب و مقالات برنامه نویسی و دیجیتال مارکتینگ">
    <meta property="og:type" content="website">
    <meta name="robots" content="index, follow">
@endsection

<section class="blog-section">
    <div class="blog-container">
        
        <!-- هدر وبلاگ -->
        <div class="blog-header" data-aos="fade-down">
            <h1 class="blog-title">
                <i class="fas fa-blog"></i>
                وبلاگ شایان وب مستر
            </h1>
            <p class="blog-subtitle">
                آخرین مطالب و مقالات آموزشی در زمینه برنامه نویسی و دیجیتال مارکتینگ
            </p>
        </div>

        <!-- لیست پست‌ها -->
        @php
            $hasPosts = false;
        @endphp

        @foreach ($post as $item)
            @if ($item->is_published == 1)
                @php $hasPosts = true; @endphp
                <div class="blog-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                    <div class="blog-card-header">
                        <img class="blog-card-image" src="{{ asset('img/'.$item->featured_image) }}" alt="{{ $item->title }}">
                        <div class="blog-card-title">
                            <a href="{{ url('blog/blogDetail/'.$item->slug) }}">{{ $item->title }}</a>
                        </div>
                    </div>
                    <div class="blog-card-url">
                        <i class="fas fa-link"></i>
                        shayanwebmaster.ir/blog/{{ $item->slug }}
                    </div>
                    <div class="blog-card-date">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $item->published_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($item->published_at))->format('j F Y') : 'منتشر نشده' }}
                    </div>
                    <div class="blog-card-meta">
                        {{ $item->meta_description }}
                    </div>
                </div>
            @endif
        @endforeach

        @if (!$hasPosts)
            <div class="no-posts" data-aos="fade-up">
                <i class="fas fa-newspaper"></i>
                <p>هیچ مطلبی یافت نشد</p>
                <p style="font-size: 0.9rem; margin-top: 10px;">به زودی مطالب جدید منتشر می‌شود</p>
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