@extends('layouts.app')

@section('meta')
<title>{{ $service->title }} | شایان وبمستر</title>

<meta name="description"
      content="{{ \Illuminate\Support\Str::limit(strip_tags($service->description),160) }}">

<meta name="keywords"
      content="{{ $service->title }}, خدمات دیجیتال, طراحی سایت, سئو, هوش مصنوعی">



<meta property="og:title" content="{{ $service->title }}">
<meta property="og:description"
      content="{{ \Illuminate\Support\Str::limit(strip_tags($service->description),160) }}">
<meta property="og:image"
      content="{{ asset('img/'.$service->image) }}">
<meta property="og:url"
      content="{{ url()->current() }}">

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => $service->title,
            'description' => \Illuminate\Support\Str::limit(strip_tags($service->description), 300),
            'image' => asset('img/' . $service->image),
            'url' => url()->current(),
            'provider' => ['@id' => url('/') . '#organization'],
            'areaServed' => 'IR',
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'خانه', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'خدمات', 'item' => route('services.all')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title, 'item' => url()->current()],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endsection

@section('content')

<section class="service-hero-section">

    <div class="container">

        <div class="service-breadcrumb">

            <a href="{{ url('/') }}">
                خانه
            </a>

            <span>/</span>

            <a href="{{ route('services.all') }}">
                خدمات
            </a>

            <span>/</span>

            <strong>
                {{ $service->title }}
            </strong>

        </div>

        <div class="service-hero-card">

            <div class="service-image">

                <img
                    src="{{ asset('img/'.$service->image) }}"
                    alt="{{ $service->title }}"
                    loading="eager">

            </div>

            <div class="service-info">

                <span class="section-badge">
                    خدمات تخصصی
                </span>

                <h1>
                    {{ $service->title }}
                </h1>

                <p>

                    {{ \Illuminate\Support\Str::limit(strip_tags($service->description),250) }}

                </p>

                <div class="hero-buttons">

                    <a href="{{ route('sefaresh') }}"
                       class="primary-btn">

                        ثبت سفارش

                    </a>

                    <a href="{{ route('services.all') }}"
                       class="secondary-btn">

                        همه خدمات

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="service-content-section">

    <div class="container">

        <div class="content-card">

            <div class="section-header">

                <span class="section-badge">
                    توضیحات کامل
                </span>

                <h2 class="section-title">
                    درباره این خدمت
                </h2>

            </div>

            <div class="service-content">

                {!! $service->description !!}

            </div>

        </div>

    </div>

</section>

<section class="related-projects">

    <div class="container">

        <div class="section-header text-center">

            <span class="section-badge">
                نمونه کارها
            </span>

            <h2 class="section-title">

                پروژه‌های مرتبط با

                <span class="gradient-text">
                    {{ $service->title }}
                </span>

            </h2>

            <p class="section-subtitle">

                برخی از پروژه‌های انجام شده در این حوزه

            </p>

        </div>

        <div class="projects-grid">

            @forelse($nemonekars as $project)

                <div class="project-card">

                    <div class="project-image">

                        <img
                            src="{{ asset('img/'.$project->image) }}"
                            alt="{{ $project->title }}"
                            loading="lazy">

                    </div>

                    <div class="project-content">

                        <h3>

                            {{ $project->title }}

                        </h3>

                        <p>

                            {{ \Illuminate\Support\Str::limit(strip_tags($project->describtion),120) }}

                        </p>

                    </div>

                </div>

            @empty

                <div class="empty-projects">

                    <h3>

                        هنوز نمونه کاری ثبت نشده است

                    </h3>

                </div>

            @endforelse

        </div>

    </div>

</section>

<section class="cta-section">

    <div class="container">

        <div class="cta-card">

            <h2>

                آماده شروع پروژه هستید؟

            </h2>

            <p>

                برای دریافت مشاوره رایگان و ثبت سفارش با ما در ارتباط باشید.

            </p>

            <a href="{{ route('sefaresh') }}"
               class="primary-btn">

                درخواست مشاوره

            </a>

        </div>

    </div>

</section>

<style>

.service-hero-section{
    padding:140px 0 80px;
}

.service-breadcrumb{
    margin-bottom:40px;
    color:rgba(255,255,255,.6);
}

.service-breadcrumb a{
    color:#a78bfa;
    text-decoration:none;
}

.service-hero-card{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:50px;
    align-items:center;
}

.service-image{
    border-radius:30px;
    overflow:hidden;
    border:1px solid rgba(167,139,250,.2);
}

.service-image img{
    width:100%;
    display:block;
}

.service-info h1{
    font-size:3rem;
    color:#fff;
    margin:20px 0;
}

.service-info p{
    color:rgba(255,255,255,.75);
    line-height:2;
}

.hero-buttons{
    display:flex;
    gap:15px;
    margin-top:35px;
}

.primary-btn{
    padding:14px 28px;
    border-radius:14px;
    text-decoration:none;
    color:#fff;
    background:linear-gradient(135deg,#7c3aed,#a855f7);
    transition:.3s;
}

.primary-btn:hover{
    transform:translateY(-3px);
}

.secondary-btn{
    padding:14px 28px;
    border-radius:14px;
    text-decoration:none;
    color:#fff;
    border:1px solid rgba(255,255,255,.15);
}

.service-content-section{
    padding:100px 0;
}

.content-card{
    background:rgba(255,255,255,.03);
    border:1px solid rgba(167,139,250,.15);
    border-radius:30px;
    padding:50px;
    backdrop-filter:blur(20px);
}

.service-content{
    color:rgba(255,255,255,.85);
    line-height:2.2;
}

.related-projects{
    padding:100px 0;
}

.projects-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
    margin-top:50px;
}

.project-card{
    background:rgba(255,255,255,.03);
    border:1px solid rgba(167,139,250,.15);
    border-radius:24px;
    overflow:hidden;
    transition:.4s;
    backdrop-filter:blur(15px);
}

.project-card:hover{
    transform:translateY(-8px);
    border-color:#8b5cf6;
    box-shadow:
    0 0 25px rgba(139,92,246,.25);
}

.project-image{
    height:260px;
    overflow:hidden;
}

.project-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.6s;
}

.project-card:hover img{
    transform:scale(1.08);
}

.project-content{
    padding:25px;
}

.project-content h3{
    color:#fff;
    margin-bottom:12px;
}

.project-content p{
    color:rgba(255,255,255,.7);
    line-height:2;
}

.empty-projects{
    grid-column:1/-1;
    text-align:center;
    padding:60px;
    border-radius:24px;
    background:rgba(255,255,255,.03);
}

.empty-projects h3{
    color:#fff;
}

.cta-section{
    padding:40px 0 120px;
}

.cta-card{
    text-align:center;
    padding:60px;
    border-radius:30px;
    background:
    linear-gradient(
    135deg,
    rgba(124,58,237,.15),
    rgba(168,85,247,.1)
    );
    border:1px solid rgba(167,139,250,.2);
}

.cta-card h2{
    color:#fff;
    margin-bottom:15px;
}

.cta-card p{
    color:rgba(255,255,255,.75);
    margin-bottom:30px;
}

@media(max-width:992px){

    .service-hero-card{
        grid-template-columns:1fr;
    }

    .projects-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:768px){

    .service-info h1{
        font-size:2rem;
    }

    .projects-grid{
        grid-template-columns:1fr;
    }

    .content-card{
        padding:25px;
    }

    .hero-buttons{
        flex-direction:column;
    }

    .cta-card{
        padding:30px 20px;
    }

}

</style>

@endsection