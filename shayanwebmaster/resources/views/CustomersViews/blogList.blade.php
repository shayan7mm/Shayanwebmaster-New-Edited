@extends('layouts.app')

@section('content')
<!-- CSS here -->
<link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/font-awesome-pro.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/flaticon_gerold.css') }}">
<link rel="stylesheet" href="{{ asset('css/nice-select.css') }}">
<link rel="stylesheet" href="{{ asset('css/backToTop.css') }}">
<link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/swiper.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/odometer-theme-default.css') }}">
<link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('css/main.css') }}">
<link rel="stylesheet" href="{{ asset('css/light-mode.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

<style>
/* Blog Tag Page Styles - Neon Theme */
.blog-tag-hero {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(0, 0, 0, 0.98));
    padding: 120px 0 60px;
    border-bottom: 1px solid var(--border);
    position: relative;
}

.blog-tag-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.03) 0%, transparent 50%);
    pointer-events: none;
}

.tag-header {
    text-align: center;
    position: relative;
    z-index: 1;
}

.tag-icon {
    font-size: 3rem;
    color: var(--accent-cyan);
    margin-bottom: 20px;
    display: inline-block;
}

.tag-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.tag-count {
    color: var(--text-secondary);
    font-size: 1rem;
}

.tag-count i {
    color: var(--accent-cyan);
    margin-left: 6px;
}

/* Blog Cards Container */
.blog-cards-container {
    padding: 60px 0;
    position: relative;
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
}

/* Blog Card */
.blog-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
}

.blog-card:hover {
    border-color: var(--accent-cyan);
    transform: translateY(-5px);
    box-shadow: 0 20px 40px -15px rgba(0, 255, 255, 0.2);
}

.blog-card-img {
    position: relative;
    overflow: hidden;
    height: 200px;
}

.blog-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.blog-card:hover .blog-card-img img {
    transform: scale(1.05);
}

.blog-card-content {
    padding: 20px;
}

.blog-card-tag {
    display: inline-block;
    background: rgba(0, 255, 255, 0.1);
    border: 1px solid var(--accent-cyan);
    color: var(--accent-cyan);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    margin-bottom: 12px;
}

.blog-card-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.4;
}

.blog-card-title a {
    color: var(--text-primary);
    text-decoration: none;
    transition: color 0.2s ease;
}

.blog-card-title a:hover {
    color: var(--accent-cyan);
}

.blog-card-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 12px;
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.blog-card-meta i {
    color: var(--accent-cyan);
    margin-left: 4px;
}

.blog-card-excerpt {
    color: var(--text-secondary);
    font-size: 0.85rem;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.blog-card-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 15px;
    color: var(--accent-cyan);
    text-decoration: none;
    font-size: 0.85rem;
    transition: gap 0.2s ease;
}

.blog-card-link:hover {
    gap: 12px;
}

/* No Posts */
.no-posts {
    text-align: center;
    padding: 60px 20px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 20px;
}

.no-posts i {
    font-size: 4rem;
    color: var(--accent-cyan);
    margin-bottom: 20px;
    display: inline-block;
}

.no-posts h3 {
    color: var(--text-primary);
    margin-bottom: 10px;
}

.no-posts p {
    color: var(--text-secondary);
}

/* Responsive */
@media (max-width: 768px) {
    .blog-tag-hero {
        padding: 100px 0 40px;
    }
    .tag-title {
        font-size: 1.8rem;
    }
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    .blog-card-img {
        height: 180px;
    }
}

@media (max-width: 480px) {
    .tag-title {
        font-size: 1.5rem;
    }
    .tag-icon {
        font-size: 2rem;
    }
    .blog-card-content {
        padding: 15px;
    }
    .blog-card-title {
        font-size: 1rem;
    }
}
</style>

@section('meta')
<title>وبلاگ‌ها - {{ $tag }} | شایان وب مستر</title>
<meta name="description" content="لیست تمام مقالات و پست‌های مرتبط با برچسب {{ $tag }} در شایان وب مستر. آخرین مطالب و آموزش‌های تخصصی برنامه‌نویسی و دیجیتال مارکتینگ">
<meta name="keywords" content="{{ $tag }}, وبلاگ, مقالات, آموزش, برنامه نویسی, دیجیتال مارکتینگ">
<meta name="author" content="شایان مرادی">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="وبلاگ‌ها - {{ $tag }} | شایان وب مستر">
<meta property="og:description" content="مطالب مرتبط با برچسب {{ $tag }} در شایان وب مستر">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="وبلاگ‌ها - {{ $tag }} | شایان وب مستر">
<meta name="twitter:description" content="مطالب مرتبط با برچسب {{ $tag }}">
@endsection

<!-- Hero Section -->
<section class="blog-tag-hero">
    <div class="container">
        <div class="tag-header" data-aos="fade-down">
            <div class="tag-icon">
                <i class="fas fa-tag"></i>
            </div>
           <h1 class="tag-title" style="color: #ffffff; background: none; -webkit-text-fill-color: #ffffff;">پست‌های مرتبط با: {{ $tag }}</h1>
            <div class="tag-count">
                <i class="fas fa-newspaper"></i> {{ $posts->count() }} مقاله
            </div>
        </div>
    </div>
</section>

<!-- Blog Posts Section -->
<section class="blog-cards-container">
    <div class="container">
        @if($posts->count() > 0)
        <div class="blog-grid">
            @foreach ($posts as $item)
                @if ($item->is_published == 1)
                <div class="blog-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                    <div class="blog-card-img">
                        <img src="{{ asset('img/'.$item->featured_image) }}" alt="{{ $item->title }}">
                    </div>
                    <div class="blog-card-content">
                        <span class="blog-card-tag">
                            <i class="fas fa-tag"></i> {{ $tag }}
                        </span>
                        <h3 class="blog-card-title">
                            <a href="{{ url('blog/blogDetail/'.$item->slug) }}">{{ $item->title }}</a>
                        </h3>
                        <div class="blog-card-meta">
                            <span><i class="fas fa-calendar"></i> {{ $item->published_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($item->published_at))->format('j F Y') : 'منتشر نشده' }}</span>
                            <span><i class="fas fa-clock"></i> {{ $item->reading_time ?? '۵'}} دقیقه</span>
                        </div>
                        <div class="blog-card-excerpt">
                            {{ Str::limit($item->meta_description ?? $item->excerpt ?? strip_tags($item->content), 120) }}
                        </div>
                        <a href="{{ url('blog/blogDetail/'.$item->slug) }}" class="blog-card-link">
                            ادامه مطلب <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @else
        <div class="no-posts" data-aos="fade-up">
            <i class="fas fa-inbox"></i>
            <h3>هیچ پستی یافت نشد</h3>
            <p>هنوز هیچ مقاله‌ای با برچسب <strong>{{ $tag }}</strong> منتشر نشده است.</p>
            <a href="{{ route('blog') }}" class="btn btn-primary" style="margin-top: 20px; display: inline-block;">
                <i class="fas fa-arrow-right"></i> بازگشت به وبلاگ
            </a>
        </div>
        @endif
    </div>
</section>

<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/nice-select.min.js') }}"></script>
<script src="{{ asset('js/backToTop.js') }}"></script>
<script src="{{ asset('js/smooth-scroll.js') }}"></script>
<script src="{{ asset('js/wow.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>

<script>
// AOS Animation
AOS.init({
    once: true,
    duration: 600,
    offset: 80
});
</script>
@endsection