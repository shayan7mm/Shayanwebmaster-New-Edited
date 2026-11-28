@extends('layouts.app')

@section('meta')
<title>خدمات طراحی سایت، سئو، هوش مصنوعی و گرافیک | شایان وبمستر</title>

<meta name="description" content="مشاهده تمامی خدمات شایان وبمستر شامل طراحی سایت اختصاصی، سئو، طراحی لوگو و گرافیک، هوش مصنوعی، اتوماسیون کسب و کار و راهکارهای دیجیتال مارکتینگ.">

<meta name="keywords" content="طراحی سایت, سئو, طراحی لوگو, طراحی گرافیک, هوش مصنوعی, طراحی وب سایت, خدمات دیجیتال مارکتینگ">



<meta property="og:type" content="website">
<meta property="og:title" content="خدمات شایان وبمستر">
<meta property="og:description" content="مشاهده تمامی خدمات تخصصی طراحی سایت، سئو، هوش مصنوعی و گرافیک.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('img/favicon.png') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="خدمات شایان وبمستر">
<meta name="twitter:description" content="خدمات تخصصی توسعه کسب و کار دیجیتال">
<meta name="twitter:image" content="{{ asset('img/favicon.png') }}">

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'خدمات شایان وبمستر',
    'numberOfItems' => $services->count(),
    'itemListElement' => $services->values()->map(fn ($s, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $s->title, 'url' => route('service.show', $s->slug),
    ])->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endsection

@section('content')

<section class="services-page">

    <div class="container">

        <div class="section-header text-center" data-aos="fade-up">

            <span class="section-badge">
                خدمات تخصصی
            </span>

            <h1 class="section-title">
                خدمات حرفه‌ای برای
                <span class="gradient-text">
                    رشد کسب‌وکار شما
                </span>
            </h1>

            <p class="section-subtitle">
                مجموعه‌ای از خدمات تخصصی طراحی سایت، سئو، هوش مصنوعی،
                برندینگ و توسعه دیجیتال برای کسب‌وکارهای مدرن
            </p>

        </div>

        <div class="services-grid">

            @foreach($services as $service)

                <article
                    class="service-card"
                    data-aos="fade-up">

                    <a href="{{ route('service.show',$service->slug) }}"
                       class="service-link">

                        <div class="service-image-wrapper">

                            <img
                                src="{{ asset('img/'.$service->image) }}"
                                alt="{{ $service->title }}"
                                loading="lazy"
                                decoding="async"
                                class="service-image">

                        </div>

                        <div class="service-content">

                            <h2 class="service-title">
                                {{ $service->title }}
                            </h2>

                            <p class="service-description">

                                {{ \Illuminate\Support\Str::limit(strip_tags($service->description),120) }}

                            </p>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
<style>

.services-page{
    padding:120px 0 80px;
}

.services-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
    margin-top:60px;
}

.service-card{
    position:relative;
    overflow:hidden;
    border-radius:24px;
    background:rgba(255,255,255,.03);
    border:1px solid rgba(255,255,255,.08);
    backdrop-filter:blur(20px);
    transition:.4s;
}

.service-card:hover{
    transform:translateY(-8px);
    border-color:rgba(0,255,255,.25);
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

.service-link{
    text-decoration:none;
    color:inherit;
    display:block;
    height:100%;
}

.service-image-wrapper{
    overflow:hidden;
    height:250px;
}

.service-image{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.5s;
}

.service-card:hover .service-image{
    transform:scale(1.08);
}

.service-content{
    padding:25px;
}

.service-title{
    color:#fff;
    font-size:1.3rem;
    margin-bottom:15px;
    font-weight:700;
}

.service-description{
    color:rgba(255,255,255,.75);
    line-height:2;
    font-size:.95rem;
    margin-bottom:25px;
}

.service-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:12px 24px;
    border-radius:12px;
    background:linear-gradient(
        135deg,
        var(--primary-color),
        var(--secondary-color)
    );
    color:#fff;
    font-size:.9rem;
    font-weight:600;
    transition:.3s;
}

.service-card:hover .service-btn{
    transform:translateX(-5px);
}

@media(max-width:992px){

    .services-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:768px){

    .services-page{
        padding:90px 0 60px;
    }

    .services-grid{
        grid-template-columns:1fr;
        gap:20px;
    }

    .service-image-wrapper{
        height:220px;
    }

    .service-content{
        padding:20px;
    }

}

</style>

@endsection