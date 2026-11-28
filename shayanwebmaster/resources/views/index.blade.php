@extends('layouts.app')
@section('title', 'شایان وب مستر | طراحی سایت، سئو و دیجیتال مارکتینگ')
@section('description', 'طراحی سایت اختصاصی، سئو، طراحی لوگو، اتصال به هوش مصنوعی و دیجیتال مارکتینگ با شایان وب مستر. مشاوره رایگان و اجرای اصولی پروژه.')
@section('content')

<section class="swm-neural-hero">

<style>
.swm-neural-hero{
    position: relative;
    min-height: 82vh;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    padding:90px 20px 40px;
    isolation:isolate;
}

.swm-neural-hero *{
    box-sizing:border-box;
}

.swm-neural-hero-container{
    width:100%;
    max-width:1150px;
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
}

.swm-bg-glow{
    position:absolute;
    width:420px;
    height:420px;
    background:radial-gradient(circle, rgba(0,255,255,.10), transparent 70%);
    filter:blur(70px);
    z-index:0;
}

.swm-circle{
    position:absolute;
    z-index:5;
    width:250px;
    height:250px;
    border-radius:50%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    backdrop-filter:blur(22px);
    background:rgba(8,15,30,.42);
    border:1px solid rgba(0,255,255,.15);

    box-shadow:
        0 0 45px rgba(0,255,255,.10),
        inset 0 0 35px rgba(0,255,255,.03);
}

.swm-circle .swm-title{
    margin:0;
    color:#7dd3fc;
    letter-spacing:5px;
    font-size:15px;
    font-weight:700;
}

.swm-circle .swm-subtitle{
    margin:8px 0;
    font-size:42px;
    line-height:1;
    font-weight:900;

    background:linear-gradient(90deg,#00ffff,#00ff99);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.swm-tagline{
    color:#dbeafe;
    font-size:13px;
    margin-top:4px;
}

.swm-divider{
    width:90px;
    height:1px;
    margin:16px 0;
    background:linear-gradient(to right,transparent,#00ffff,transparent);
}

.swm-badge{
    color:#9ae6ff;
    font-size:12px;
    line-height:1.8;
    max-width:180px;
}

.swm-neural-hero svg{
    width:100%;
    max-width:900px;
    height:auto;
    z-index:1;
}

.swm-tech-lines{
    fill:none;
    stroke:url(#swmGradLine);
    stroke-width:2;
    opacity:.75;
    filter:url(#swmGlow);
    stroke-dasharray:12;
    animation:swmDash 8s linear infinite;
}

.swm-tech-lines-strong{
    fill:none;
    stroke:url(#swmGradLineStrong);
    stroke-width:2.5;
    opacity:1;
    filter:url(#swmGlow);
    stroke-dasharray:15;
    animation:swmDash 5s linear infinite;
}

.swm-node{
    fill:#00ffff;
    filter:drop-shadow(0 0 8px #00ffff);
}

.swm-node-inner{
    fill:white;
}

.swm-pulse-dot{
    fill:#00ffff;
    animation:swmPulse 2s infinite;
}

.swm-concentric-main{
    fill:none;
    stroke:#00ffff;
    stroke-width:2;
    opacity:.35;
}

.swm-concentric-secondary{
    fill:none;
    stroke:#00ff99;
    stroke-width:1.5;
    opacity:.22;
}

.swm-ring-rotate{
    transform-origin:center;
    animation:swmRotate 30s linear infinite;
}

.swm-ring-rotate.fast{
    animation-duration:12s;
}

@keyframes swmRotate{
    from{transform:rotate(0deg)}
    to{transform:rotate(360deg)}
}

@keyframes swmPulse{
    0%,100%{
        opacity:.4;
        transform:scale(1);
    }
    50%{
        opacity:1;
        transform:scale(1.8);
    }
}

@keyframes swmDash{
    to{
        stroke-dashoffset:-100;
    }
}

/* =========================
   TABLET
========================= */

@media(max-width:992px){

    .swm-neural-hero{
        min-height:70vh;
        padding:80px 15px 30px;
    }

    .swm-neural-hero svg{
        max-width:760px;
    }

    .swm-circle{
        width:210px;
        height:210px;
    }

    .swm-circle .swm-subtitle{
        font-size:34px;
    }
}

/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .swm-neural-hero{
        min-height:auto;
        padding:95px 10px 15px;
    }

    .swm-neural-hero-container{
        min-height:420px;
    }

    .swm-neural-hero svg{
        max-width:100%;
        transform:scale(1.08);
    }

    .swm-circle{
        width:165px;
        height:165px;
        padding:15px;
    }

    .swm-circle .swm-title{
        font-size:11px;
        letter-spacing:2px;
    }

    .swm-circle .swm-subtitle{
        font-size:24px;
        margin:6px 0;
    }

    .swm-tagline{
        font-size:10px;
    }

    .swm-divider{
        margin:10px 0;
        width:60px;
    }

    .swm-badge{
        font-size:9px;
        line-height:1.6;
    }

    .swm-bg-glow{
        width:250px;
        height:250px;
        filter:blur(50px);
    }

}

</style>

<div class="swm-neural-hero-container">

    <div class="swm-bg-glow"></div>

    <div class="swm-circle">
        <p class="swm-title">AI STARTUP</p>
        <p class="swm-subtitle">خطرناکه!</p>
        <div class="swm-tagline">مراقب ماتریکس باش</div>
        <div class="swm-divider"></div>
        <div class="swm-badge">• طراحی مدرن • شیک • خاص •</div>
    </div>

    <svg viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">

        <defs>

            <linearGradient id="swmGradLine" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#00f5ff"/>
                <stop offset="40%" stop-color="#00ffbf"/>
                <stop offset="100%" stop-color="#00b4ff"/>
            </linearGradient>

            <linearGradient id="swmGradLineStrong" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#00ffea"/>
                <stop offset="50%" stop-color="#00ff99"/>
                <stop offset="100%" stop-color="#00f5ff"/>
            </linearGradient>

            <filter id="swmGlow" x="-100%" y="-100%" width="300%" height="300%">
                <feGaussianBlur stdDeviation="4" result="blur"/>
                <feFlood flood-color="#00ffff" flood-opacity="0.9"/>
                <feComposite in="blur" in2="SourceGraphic" operator="in"/>
                <feMerge>
                    <feMergeNode/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>

        </defs>

        <g class="swm-ring-rotate">
            <circle class="swm-concentric-main" cx="450" cy="300" r="245" />
            <circle class="swm-concentric-secondary" cx="450" cy="300" r="280" />
        </g>

        <g class="swm-ring-rotate fast">
            <circle class="swm-concentric-secondary"
                    cx="450"
                    cy="300"
                    r="320"
                    stroke-dasharray="2 18"/>
        </g>

        <path class="swm-tech-lines-strong" d="M40,110 H190 Q240,110 265,145 T310,200 H370 Q410,200 435,245 T480,310 H500" />
        <path class="swm-tech-lines" d="M40,170 H180 Q230,170 255,210 T300,265 H360 Q400,265 425,310 T470,370 H500" />
        <path class="swm-tech-lines" d="M40,230 H170 Q220,230 245,275 T290,335 H350 Q390,335 415,385 T460,450 H500" />
        <path class="swm-tech-lines" d="M40,290 H160 Q210,290 235,335 T280,395 H340 Q380,395 405,445 T450,510 H500" />

        <path class="swm-tech-lines-strong" d="M860,110 H710 Q660,110 635,145 T590,200 H530 Q490,200 465,245 T420,310 H400" />
        <path class="swm-tech-lines" d="M860,170 H720 Q670,170 645,210 T600,265 H540 Q500,265 475,310 T430,370 H400" />
        <path class="swm-tech-lines" d="M860,230 H730 Q680,230 655,275 T610,335 H550 Q510,335 485,385 T440,450 H400" />
        <path class="swm-tech-lines" d="M860,290 H740 Q690,290 665,335 T620,395 H560 Q520,395 495,445 T450,510 H400" />

        <circle class="swm-node" cx="460" cy="250" r="11" />
        <circle class="swm-node-inner" cx="460" cy="250" r="5" />

        <circle class="swm-node" cx="460" cy="365" r="11" />
        <circle class="swm-node-inner" cx="460" cy="365" r="5" />

        <circle class="swm-pulse-dot" cx="190" cy="150" r="3.6" />
        <circle class="swm-pulse-dot" cx="720" cy="140" r="3.6" />
        <circle class="swm-pulse-dot" cx="210" cy="300" r="3.6" />
        <circle class="swm-pulse-dot" cx="690" cy="310" r="3.6" />

    </svg>

</div>

</section>


    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content" data-aos="fade-up">
                <div class="hero-badge">
                    <span class="pulse-dot"></span>
                   دنیای نامحدود مشتری با دیجیتال مارکتینگ
                </div>
                
                <h1 class="hero-title">
                     <span class="gradient-text-1">شایان وب مستر</span>
                </h1>
                
                <p class="hero-subtitle">
                   نسل جدید طراحی سایت<br>
                    چت هوشمند • اتصال به هوش مصنوعی • طراحی مدرن • اصولی و جذاب • کدنویسی تمیز • تحلیل داده • همه در یک جا
                </p>
                
                <div class="hero-buttons">
                    <a href="{{ route('sefaresh') }}" target="_blank" class="btn btn-primary btn-lg">
                        <i class="fas fa-robot"></i> شروع رایگان
                    </a>
                    <a href="{{ route('services.all') }}" class="btn btn-outline btn-lg">
                        <i class="fas fa-rocket"></i> پلن‌های حرفه‌ای
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="stat-number" data-count="1219">0</h3>
                        <p>تعامل با کاربران مختلف</p>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="stat-number" data-count="52">0</h3>
                        <p>وبسایت تکمیل شده</p>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="stat-number" data-count="122">0</h3>
                        <p>برند و هویت بصری ایجاد شده</p>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="400">
                        <h3 class="stat-number" data-count="4.9">0</h3>
                        <p>امتیاز کاربران و رضایت از ما</p>
                    </div>
                </div>
            </div>
            
            <div class="hero-visual" data-aos="fade-left" data-aos-delay="200">
                <div class="floating-card">
                    <div class="code-snippet">
                        <div class="code-header">
                            <span class="dot red"></span>
                            <span class="dot yellow"></span>
                            <span class="dot green"></span>
                        </div>
                        <pre><code class="typing-effect">سلام! 👋
من شایان  هستم
برنامه نویس و عاشق کد زدن
از کدنویسی تا پولدار شدن،
تکنولوژی برای رفع چالش ها
بگو چی می‌خوای؟ </code></pre>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <p>اسکرول کنید</p>
        </div>
    </section>

    <!-- ==================== FEATURES SECTION ==================== -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-badge">چرا تیم ما متفاوت است؟</span>
                <h2 class="section-title">
                    ما فقط طراح نیستیم، <span class="gradient-text">آینده هستیم</span>
                </h2>
                <p class="section-subtitle">
                ما سعی میکنیم همواره بر لبه تکنولوژی گام برداریم و همواره خدمات به روز تحویل دهیم. 
                </p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-language"></i>
                    </div>
                    <h3>نیاز سنجی کامل و دقیق</h3>
                    <p>ما نه تنها نیاز شما و خواسته های مورد نظرتان را بطور دقیق بررسی و تحلیل میکنیم بلکه بازار هدف و آینده ایده تان را هم برایتان شفاف میکنیم.</p>
                </div>
                
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>طراحی جدید و منتال</h3>
                    <p>سعی ما بر این است که همواره جدید ترین ذهنیت ها و ایده ها را در طراحی ها بکار گیریم. خلاقیت  و نو آوری که باعث میشود طراحی امروز برای مد فردا هم جواب دهد.</p>
                </div>
                
                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>کدنویسی مقیاس پذیر</h3>
                    <p>پروژه های ما همواره قابلیت رشد و ارتقا را دارند . با کدنویسی اصولی و دقیق فضایی ایجاد میکنیم که شما نامحدود رشد کنید.</p>
                </div>
                
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>حریم خصوصی ۱۰۰٪</h3>
                    <p>همواره حریم خصوصی و امنیت کاربران برای ما اولویت است. رعایت استاندارد های امنیتی یکی از اصول ما در اجرا است.</p>
                </div>
                
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>سرعت خیره‌کننده</h3>
                    <p>بی شک یکی از نقاط قوت هر وبسایت سرعت بالا و تایم پاسخگویی پایین است. پروژه های ما در سرعت حرف اول را میزنند.</p>
                </div>
                
                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-infinity"></i>
                    </div>
                    <h3>بدون محدودیت و مرز</h3>
                    <p>بدون حد و مرز ایده ها و رویاهای شما را به عمل تبدیل میکنیم . ذهن نامحدود نیازمند مهارت نا محدود و منتهی به دستاورد های نامحدود میشود.</p>
                </div>
            </div>
        </div>
    </section>
 <!-- ==================== MODELS / PORTFOLIO SECTION ==================== -->
<section class="portfolio" id="portfolio">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">نمونه کار های ما</span>
            <h2 class="section-title">
               تعدادی از<span class="gradient-text-1">پروژه هایی که ما انجام داده ایم</span>
            </h2>
            <p class="section-subtitle">
            در این بخش فقط تعدادی از پروژه هایی که توسط تیم ما انجام شده است را مشاهده میکنید
            </p>
        </div>
        
        <div class="portfolio-grid">
            @foreach($nemonekars as $key => $item)
            <a href="/singleNemone/{{ $item->id }}" class="portfolio-item-link" style="text-decoration: none; display: block;">
                <div class="portfolio-item" data-aos="zoom-in" data-aos-delay="{{ 100 + ($key % 3) * 100 }}">
                    <div class="portfolio-image">
                        <img src="{{ asset('img/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy">
                        <div class="portfolio-overlay">
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->description }}</p>
                            <div class="portfolio-btn">
                                {{ $item->button_text ?? 'مشاهده پروژه' }} <i class="fas fa-arrow-left"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <div class="text-center mt-40" data-aos="fade-up">
            <a href="{{ route('allNemone') }}" class="btn btn-outline btn-lg">
                مشاهده همه پروژه ها <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>
</section>
    <!-- ==================== LEARNING PATH SECTION ==================== -->
    <section class="learning-path-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-badge">مسیر شروع همکاری</span>
                <h2 class="section-title">
                    از کاربر تا <span class="gradient-text">خلق ایده هایتان</span>
                </h2>
                <p class="section-subtitle">
               بین ایده های شما و مشاهده آنها در دنیای واقعی فقط چند گام فاصله هست
                </p>
            </div>
            
            <div class="learning-path">
                <div class="path-card" data-aos="fade-up" data-aos-delay="100">
                    <h3>۱. شروع</h3>
                    <p>شروع ارتباط و طرح ایده توسط شما</p>
                </div>
                <div class="path-card" data-aos="fade-up" data-aos-delay="200">
                    <h3>۲. مشاوره</h3>
                    <p>مشاوره تخصصی و بارش فکری تا رسیدن به پخته ترین نظر</p>
                </div>
                <div class="path-card" data-aos="fade-up" data-aos-delay="300">
                    <h3>۳. توسعه</h3>
                    <p>شروع طراحی و توسعه توسط تیم مجرب ما</p>
                </div>
                <div class="path-card" data-aos="fade-up" data-aos-delay="400">
                    <h3>۴. نتیجه</h3>
                    <p>تحویل کامل پروژه به همراه پشتیبانی و آموزش </p>
                </div>
            </div>
        </div>
    </section>


    <section class="student-projects">

<div class="container">

    <div class="section-header" data-aos="fade-up">
        <span class="section-badge">خدمات ما</span>
        <h2 class="section-title">خدمات تخصصی برای رشد کسب‌وکار شما</h2>
    </div>

    <div class="portfolio-grid">

        @foreach($services as $service)

        <a href="{{ route('service.show',$service->slug) }}"
           class="portfolio-item">

            <div class="portfolio-image">

                <img
                src="{{ asset('img/'.$service->image) }}"
                alt="{{ $service->title }}"
                loading="lazy"
                decoding="async">

            </div>

            <div class="portfolio-content">

                <h3>
                    {{ $service->title }}
                </h3>

                <p>
                    {{ \Illuminate\Support\Str::limit(strip_tags($service->description),80) }}
                </p>

            </div>

        </a>

        @endforeach

    </div>

   <div class="text-center mt-40" data-aos="fade-up">
            <a href="{{ route('services.all') }}" class="btn btn-outline btn-lg">
                مشاهده همه خدمات <i class="fas fa-arrow-left"></i>
            </a>
        </div>

</div>


</section>

    <!-- FAQ -->
   <section class="faq-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">سوالات متداول</span>
            <h2 class="section-title">هر آنچه باید بدانید</h2>
        </div>

        <div class="faq-item" data-aos="fade-up">
            <h4>هزینه طراحی سایت چگونه محاسبه می‌شود؟</h4>
            <p>
                هزینه هر پروژه بر اساس امکانات، تعداد صفحات، طراحی اختصاصی و نیازهای کسب‌وکار شما تعیین می‌شود. پس از بررسی نیازها، قیمت دقیق و شفاف اعلام خواهد شد و هیچ هزینه پنهانی وجود نخواهد داشت.
            </p>
        </div>

        <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
            <h4>آیا امکان پرداخت مرحله‌ای یا اقساطی وجود دارد؟</h4>
            <p>
                بله. برای راحتی مشتریان، امکان پرداخت مرحله‌ای فراهم شده است. بخشی از مبلغ در شروع پروژه و مابقی در مراحل مختلف یا زمان تحویل دریافت می‌شود.
            </p>
        </div>

        <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
            <h4>بعد از تحویل سایت پشتیبانی هم ارائه می‌دهید؟</h4>
            <p>
                بله. تمامی پروژه‌ها همراه با پشتیبانی ارائه می‌شوند تا در صورت بروز مشکل، نیاز به تغییرات یا دریافت راهنمایی، در کنار شما باشیم و سایت همیشه در بهترین وضعیت فعالیت کند.
            </p>
        </div>

        <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
            <h4>اگر از نتیجه نهایی رضایت نداشته باشم چه می‌شود؟</h4>
            <p>
                رضایت مشتری اولویت اصلی ماست. قبل از تحویل نهایی، تمامی بخش‌ها با شما بررسی می‌شود و اصلاحات لازم انجام خواهد شد تا نتیجه دقیقاً مطابق نیاز و سلیقه شما باشد.
            </p>
        </div>

        <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
            <h4>آیا سایت در موبایل و تبلت هم به‌درستی نمایش داده می‌شود؟</h4>
            <p>
                بله. تمامی سایت‌ها به‌صورت کاملاً ریسپانسیو طراحی می‌شوند تا در موبایل، تبلت و دسکتاپ بهترین ظاهر و عملکرد را داشته باشند.
            </p>
        </div>

        <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
            <h4>آیا سایت برای گوگل و سئو بهینه خواهد بود؟</h4>
            <p>
                بله. تمامی پروژه‌ها با رعایت اصول فنی سئو، سرعت مناسب، ساختار استاندارد و تجربه کاربری بهینه طراحی می‌شوند تا شانس دیده شدن شما در نتایج گوگل افزایش پیدا کند.
            </p>
        </div>

        <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
            <h4>چرا باید برای کسب‌وکارم سایت داشته باشم؟</h4>
            <p>
                امروزه بیشتر مشتریان قبل از خرید یا دریافت خدمات در اینترنت جستجو می‌کنند. یک وب‌سایت حرفه‌ای اعتبار برند شما را افزایش می‌دهد، مشتریان جدید جذب می‌کند و به صورت ۲۴ ساعته نماینده کسب‌وکار شما خواهد بود.
            </p>
        </div>

    </div>
</section>

   

@endsection

