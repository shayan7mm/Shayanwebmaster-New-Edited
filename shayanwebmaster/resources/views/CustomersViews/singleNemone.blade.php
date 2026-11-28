@extends('layouts.app')

@section('meta')
<!-- ==================== SEO META TAGS ==================== -->
<title>{{ $nemone->name ?? $nemone->title }} | جزئیات نمونه کار شایان وبمستر</title>

<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($nemone->describtion ?? $nemone->title ?? ''), 160) }}">

<meta name="keywords" content="نمونه کار, {{ $nemone->name ?? $nemone->title }}, طراحی سایت, شایان وبمستر">

<meta name="author" content="شایان مرادی">



<!-- Open Graph / Facebook -->
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $nemone->name ?? $nemone->title }} | شایان وبمستر">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($nemone->describtion ?? $nemone->title ?? ''), 160) }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('img/' . ($nemone->image ?? 'favicon.png')) }}">
<meta property="og:site_name" content="شایان وبمستر">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $nemone->name ?? $nemone->title }}">
<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($nemone->describtion ?? $nemone->title ?? ''), 160) }}">
<meta name="twitter:image" content="{{ asset('img/' . ($nemone->image ?? 'favicon.png')) }}">

<!-- Schema.org JSON-LD -->
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CreativeWork',
    'name' => $nemone->name ?? $nemone->title,
    'description' => \Illuminate\Support\Str::limit(strip_tags($nemone->describtion ?? ''), 300),
    'image' => asset('img/' . ($nemone->image ?? 'favicon.png')),
    'url' => url()->current(),
    'creator' => ['@id' => url('/') . '#organization'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endsection

@section('content')

<!-- ==================== PAGE CONTENT ==================== -->
<section class="single-nemone-page" style="padding: 120px 0 80px; min-height: 100vh;">
    <div class="container" style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
        
        <!-- دکمه برگشت -->
        <div style="margin-bottom: 30px; text-align: right;">
            <a href="{{ route('allNemone') }}" class="back-button" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 50px; text-decoration: none; color: #fff; border: 1px solid rgba(255,255,255,0.1); transition: 0.3s;">
                <i class="fas fa-arrow-right"></i>
                <span>بازگشت به نمونه کارها</span>
            </a>
        </div>
        
        <!-- کارت اصلی -->
        <div class="nemone-card" style="background: rgba(10, 10, 20, 0.6); backdrop-filter: blur(12px); border-radius: 32px; border: 1px solid rgba(255, 255, 255, 0.08); overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
            
            <!-- تصویر اصلی -->
            <div class="nemone-image-wrapper" style="overflow: hidden; border-bottom: 1px solid rgba(255,255,255,0.1);">
                <img src="{{ asset('img/' . ($nemone->image ?? 'default.jpg')) }}" 
                     alt="{{ $nemone->name ?? $nemone->title ?? 'نمونه کار' }}" 
                     class="nemone-main-image"
                     style="width: 100%; height: auto; max-height: 500px; object-fit: cover; transition: 0.5s;">
            </div>
            
            <!-- محتوای اصلی -->
            <div class="nemone-content" style="padding: 40px;">
                
                <!-- عنوان -->
                <h1 class="nemone-title" style="font-size: 2rem; margin-bottom: 20px; font-weight: 700; background: linear-gradient(135deg, #fff, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center;">
                    {{ $nemone->name ?? $nemone->title ?? 'بدون عنوان' }}
                </h1>
                
                <!-- توضیحات -->
                <div class="nemone-description" style="color: rgba(255,255,255,0.8); line-height: 2; font-size: 1rem; text-align: justify; margin-bottom: 30px;">
                    {!! $nemone->describtion ?? $nemone->title ?? 'توضیحاتی برای این نمونه کار موجود نیست.' !!}
                </div>
                
                <!-- دکمه‌های اقدام -->
                <div class="nemone-actions" style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    @if(isset($nemone->live_link) && $nemone->live_link)
                        <a href="{{ $nemone->live_link }}" target="_blank" class="btn-live" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #0066ff, #8a2be2); padding: 12px 30px; border-radius: 50px; text-decoration: none; color: #fff; font-weight: 600; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,102,255,0.3);">
                            <i class="fas fa-external-link-alt"></i>
                            <span>پیش‌نمایش زنده</span>
                        </a>
                    @endif
                    <a href="{{ route('sefaresh') }}" class="btn-order" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.15); padding: 12px 30px; border-radius: 50px; text-decoration: none; color: #fff; font-weight: 600; transition: 0.3s;">
                        <i class="fas fa-shopping-cart"></i>
                        <span>ثبت سفارش مشابه</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- گالری تصاویر چندگانه (اسلایدر) -->
        @if(isset($multyImages) && $multyImages && count($multyImages) > 0)
            @php
                $projectImages = $multyImages->filter(function($img) use ($nemone) {
                    return $img->nemonekar_id == $nemone->id;
                });
            @endphp
            
            @if(count($projectImages) > 0)
                <div class="gallery-section" style="margin-top: 60px;">
                    <div class="gallery-header" style="text-align: center; margin-bottom: 30px;">
                        <span class="gallery-badge" style="display: inline-block; background: rgba(0, 102, 255, 0.2); padding: 5px 15px; border-radius: 50px; font-size: 0.8rem; margin-bottom: 15px;">
                            گالری تصاویر
                        </span>
                        <h2 style="font-size: 1.8rem; margin-bottom: 10px;">تصاویر بیشتر</h2>
                        <p style="opacity: 0.7;">نمایش کامل جزئیات پروژه</p>
                    </div>
                    
                    <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        @foreach($projectImages as $image)
                            <div class="gallery-item" style="background: rgba(10, 10, 20, 0.4); backdrop-filter: blur(8px); border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05); transition: 0.3s; cursor: pointer;">
                                <a href="{{ asset('img/' . $image->image) }}">
                                <img src="{{ asset('img/' . $image->image) }}" 
                                     alt="گالری {{ $nemone->name ?? $nemone->title }}"
                                     style="width: 100%; height: 200px; object-fit: cover; transition: 0.5s;"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                                     </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
        
    </div>
</section>

<style>
/* استایل‌های اختصاصی صفحه جزئیات نمونه کار */
.single-nemone-page {
    position: relative;
    overflow-x: hidden;
}

.back-button:hover {
    background: linear-gradient(135deg, #0066ff, #8a2be2) !important;
    border-color: transparent !important;
    transform: translateX(-5px);
}

.btn-live:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,102,255,0.5) !important;
}

.btn-order:hover {
    background: rgba(255,255,255,0.15) !important;
    transform: translateY(-3px);
}

.nemone-card {
    animation: fadeInUp 0.6s ease-out forwards;
}

.nemone-main-image {
    transition: 0.5s;
}

.nemone-card:hover .nemone-main-image {
    transform: scale(1.02);
}

.gallery-item {
    transition: all 0.3s;
}

.gallery-item:hover {
    transform: translateY(-5px);
    border-color: rgba(0, 102, 255, 0.4);
    box-shadow: 0 15px 30px -10px rgba(0,0,0,0.4);
}

/* انیمیشن‌ها */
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

/* ریسپانسیو */
@media (max-width: 768px) {
    .single-nemone-page {
        padding: 100px 0 60px !important;
    }
    
    .nemone-content {
        padding: 25px !important;
    }
    
    .nemone-title {
        font-size: 1.5rem !important;
    }
    
    .nemone-description {
        font-size: 0.9rem !important;
        line-height: 1.8 !important;
    }
    
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 15px !important;
    }
}

@media (max-width: 480px) {
    .nemone-content {
        padding: 20px !important;
    }
    
    .nemone-title {
        font-size: 1.3rem !important;
    }
    
    .gallery-grid {
        grid-template-columns: 1fr !important;
    }
    
    .back-button span {
        display: none;
    }
    
    .back-button {
        padding: 10px 15px !important;
    }
    
    .btn-live, .btn-order {
        padding: 10px 20px !important;
        font-size: 0.85rem !important;
    }
}

/* استایل اسکرول */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #0066ff, #8a2be2);
    border-radius: 10px;
}
</style>

@endsection