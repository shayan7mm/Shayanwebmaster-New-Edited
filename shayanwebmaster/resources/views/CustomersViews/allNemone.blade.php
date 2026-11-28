@extends('layouts.app')

@section('content')

<!-- ==================== SEO META TAGS ==================== -->
<title>نمونه کارهای طراحی سایت، سئو و هوش مصنوعی | شایان وبمستر</title>

<meta name="description" content="نمایش نمونه کارهای واقعی شایان وبمستر شامل طراحی سایت اختصاصی، پروژه‌های سئو، طراحی لوگو، هوش مصنوعی و اتوماسیون کسب و کار برای مشتریان عزیز.">

<meta name="keywords" content="نمونه کار طراحی سایت, نمونه کار سئو, نمونه کار طراحی لوگو, نمونه کار هوش مصنوعی, پروژه های شایان وبمستر, نمونه کارها">

<meta name="author" content="شایان مرادی">

<meta name="robots" content="index, follow">

<link rel="canonical" href="{{ url()->current() }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:title" content="نمونه کارهای شایان وبمستر | طراحی سایت، سئو، هوش مصنوعی">
<meta property="og:description" content="مشاهده نمونه کارهای واقعی و پروژه‌های انجام شده تیم شایان وبمستر در زمینه طراحی سایت، سئو، گرافیک و هوش مصنوعی">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('img/logo.png') }}">
<meta property="og:site_name" content="شایان وبمستر">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="نمونه کارهای شایان وبمستر">
<meta name="twitter:description" content="پروژه‌های موفق طراحی سایت، سئو و هوش مصنوعی تیم شایان وبمستر">
<meta name="twitter:image" content="{{ asset('img/logo.png') }}">

<!-- Schema.org JSON-LD -->
@if(isset($services) && $services && count($services) > 0)
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ItemList",
    "name": "نمونه کارهای شایان وبمستر",
    "description": "لیست پروژه‌های انجام شده در زمینه طراحی سایت، سئو، گرافیک و هوش مصنوعی",
    "url": "{{ url()->current() }}",
    "numberOfItems": "{{ count($services) }}",
    "itemListElement": [
        @foreach($services as $index => $service)
        {
            "@type": "ListItem",
            "position": {{ $index + 1 }},
            "name": "{{ $service->title ?? $service->name ?? 'پروژه' }}",
            "url": "{{ route('service.show', $service->slug ?? $service->id) }}",
            "description": "{{ strip_tags($service->description ?? $service->title ?? '') }}"
        }@if(!$loop->last),@endif
        @endforeach
    ]
}
</script>
@endif

<!-- ==================== PAGE CONTENT ==================== -->
<section class="services-page" style="padding: 100px 0 80px; min-height: 100vh;">
    <div class="container">
        
        <!-- هدر صفحه -->
        <div class="section-header text-center" data-aos="fade-up">
          
            
            <h1 class="section-title" style="font-size: 2.5rem; margin-bottom: 15px;">
                پروژه‌های موفق
                <span class="gradient-text" style="background: linear-gradient(135deg, #0066ff, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    شایان وبمستر
                </span>
            </h1>
            
            <p class="section-subtitle" style="max-width: 700px; margin: 0 auto; opacity: 0.8;">
                با مشاهده نمونه کارهایی که برای مشتریان عزیز انجام داده‌ایم، 
                شما می‌توانید با نحوه کار و کیفیت خدمات ما بیشتر آشنا شوید.
            </p>
        </div>
        
       <!-- گرید نمونه کارها -->
<div class="services-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 50px;">
    
    @if(isset($nemone) && $nemone && count($nemone) > 0)
        @foreach($nemone as $item)
            <article class="service-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <a href="{{ route('singleNemone', ['id' => $item->id]) }}" class="service-link">
                    
                    <div class="service-image-wrapper" style="overflow: hidden; border-radius: 20px 20px 0 0;">
                        <img src="{{ asset('img/' . ($item->image ?? 'default.jpg')) }}" 
                             alt="{{ $item->name ?? 'نمونه کار' }}" 
                             loading="lazy"
                             decoding="async"
                             class="service-image"
                             style="width: 100%; height: 220px; object-fit: cover; transition: 0.5s;">
                    </div>
                    
                    <div class="service-content" style="padding: 25px;">
                        <h2 class="service-title" style="font-size: 1.3rem; margin-bottom: 12px; font-weight: 700;">
                            {{ $item->name ?? 'بدون عنوان' }}
                        </h2>
                        
                        <p class="service-description" style="opacity: 0.75; line-height: 1.8; font-size: 0.9rem;">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->title ?? $item->name ?? ''), 120) }}
                        </p>
                        
                        <div class="service-btn" style="display: inline-flex; align-items: center; gap: 8px; margin-top: 15px; padding: 10px 20px; background: linear-gradient(135deg, #0066ff, #8a2be2); border-radius: 50px; font-size: 0.85rem; font-weight: 600; transition: 0.3s;">
                            <span>مشاهده جزئیات</span>
                            <i class="fas fa-arrow-left" style="font-size: 12px;"></i>
                        </div>
                    </div>
                </a>
            </article>
        @endforeach
    @else
        <div class="text-center" style="padding: 80px 20px; grid-column: 1/-1;">
            <i class="fas fa-folder-open" style="font-size: 64px; opacity: 0.3; margin-bottom: 20px; display: inline-block;"></i>
            <h3 style="font-size: 1.5rem; margin-bottom: 10px;">هیچ نمونه کاری یافت نشد</h3>
            <p style="opacity: 0.7;">به زودی نمونه کارهای بیشتری اضافه خواهد شد.</p>
        </div>
    @endif
</div>
    </div>
</section>

<style>
/* استایل‌های اختصاصی صفحه خدمات / نمونه کارها */
.services-page {
    position: relative;
    overflow-x: hidden;
}

.section-badge {
    display: inline-block;
    background: rgba(0, 102, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #0066ff;
    border: 1px solid rgba(0, 102, 255, 0.3);
}

.gradient-text {
    background: linear-gradient(135deg, #0066ff, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.service-card {
    background: rgba(10, 10, 20, 0.6);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    overflow: hidden;
    position: relative;
}

.service-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 0%, rgba(0, 102, 255, 0.15), transparent 70%);
    opacity: 0;
    transition: opacity 0.4s;
    pointer-events: none;
}

.service-card:hover {
    transform: translateY(-8px);
    border-color: rgba(0, 102, 255, 0.4);
    box-shadow: 0 25px 45px -12px rgba(0, 102, 255, 0.3);
}

.service-card:hover::before {
    opacity: 1;
}

.service-card:hover .service-image {
    transform: scale(1.05);
}

.service-card:hover .service-btn {
    transform: translateX(-5px);
    box-shadow: 0 5px 15px rgba(0, 102, 255, 0.4);
}

.service-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.service-title {
    color: #fff;
    transition: 0.3s;
}

.service-card:hover .service-title {
    background: linear-gradient(135deg, #0066ff, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.service-description {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.7;
}

.service-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, rgba(0, 102, 255, 0.2), rgba(138, 43, 226, 0.2));
    border: 1px solid rgba(0, 102, 255, 0.3);
    color: #fff;
    transition: all 0.3s;
}

.service-btn i {
    transition: 0.3s;
}

.service-card:hover .service-btn i {
    transform: translateX(-3px);
}

/* ریسپانسیو */
@media (max-width: 992px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }
    
    .section-title {
        font-size: 2rem !important;
    }
}

@media (max-width: 768px) {
    .services-page {
        padding: 80px 0 60px !important;
    }
    
    .services-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .section-title {
        font-size: 1.8rem !important;
    }
    
    .service-image-wrapper img {
        height: 200px !important;
    }
    
    .service-content {
        padding: 20px !important;
    }
    
    .service-title {
        font-size: 1.2rem !important;
    }
}

@media (max-width: 480px) {
    .section-title {
        font-size: 1.5rem !important;
    }
    
    .section-badge {
        font-size: 0.7rem;
        padding: 5px 15px;
    }
    
    .service-image-wrapper img {
        height: 180px !important;
    }
    
    .service-btn {
        padding: 8px 16px !important;
        font-size: 0.75rem !important;
    }
}

/* انیمیشن‌های ملایم */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.service-card {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
}

.service-card:nth-child(1) { animation-delay: 0.1s; }
.service-card:nth-child(2) { animation-delay: 0.2s; }
.service-card:nth-child(3) { animation-delay: 0.3s; }
.service-card:nth-child(4) { animation-delay: 0.4s; }
.service-card:nth-child(5) { animation-delay: 0.5s; }
.service-card:nth-child(6) { animation-delay: 0.6s; }
</style>

@endsection