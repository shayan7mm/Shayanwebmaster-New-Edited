@extends('layouts.app')

@section('content')
<!-- CSS here -->

<style>
/* Blog Single Page Styles */
.blog-single-hero {
    height: 65vh;
    min-height: 500px;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(0, 0, 0, 0.95)), url('{{ asset("img/".$post->featured_image) }}') center/cover no-repeat;
    display: flex;
    align-items: center;
    position: relative;
    margin-top: 0;
    padding: 100px 0 60px;
}

.blog-single-hero .container {
    position: relative;
    z-index: 2;
}

.section-badge {
    background: rgba(0, 255, 255, 0.15);
    border: 1px solid var(--accent-cyan);
    color: var(--accent-cyan);
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 20px;
}

.section-title {
    font-size: clamp(2rem, 5vw, 3.2rem);
    line-height: 1.3;
    color: #fff;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.blog-meta {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
    margin-top: 35px;
    padding: 12px 25px;
    background: rgba(0,0,0,0.5);
    border-radius: 50px;
    backdrop-filter: blur(10px);
    display: inline-flex;
}

.blog-meta span {
    color: #cbd5e1;
    font-size: 0.9rem;
}

.blog-meta i {
    color: var(--accent-cyan);
    margin-left: 6px;
}

/* Blog Content */
.blog-content-wrapper {
    max-width: 820px;
    margin: 0 auto;
    padding: 50px 20px;
}

.blog-content {
    line-height: 1.9;
    font-size: 1.05rem;
    color: var(--text-primary);
}

.blog-content p {
    margin-bottom: 1.5rem;
    color: var(--text-secondary);
}

.blog-content h2 {
    font-size: 1.8rem;
    color: var(--accent-cyan);
    margin: 2.5rem 0 1rem;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--border);
}

.blog-content h3 {
    font-size: 1.4rem;
    color: var(--accent-purple);
    margin: 2rem 0 1rem;
}

.blog-content img {
    max-width: 100%;
    border-radius: 16px;
    margin: 1.5rem 0;
}

.blog-content ul, .blog-content ol {
    margin: 1rem 0 1rem 1.5rem;
    padding-right: 1.5rem;
}

.blog-content li {
    margin-bottom: 0.5rem;
    color: var(--text-secondary);
}

/* Code Block */
.code-block {
    position: relative;
    margin: 2rem 0;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--border);
    background: #0a0a0f;
}

.code-header {
    background: #1a1a2e;
    padding: 10px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
    color: #94a3b8;
    border-bottom: 1px solid #2d2d44;
}

.code-block pre {
    margin: 0;
    padding: 1.2rem;
    overflow-x: auto;
    font-size: 0.85rem;
    color: #e2e8f0;
    direction: ltr;
    text-align: left;
    background: #0a0a0f;
}

.copy-btn {
    background: rgba(0, 255, 255, 0.1);
    border: 1px solid var(--accent-cyan);
    color: var(--accent-cyan);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.copy-btn:hover {
    background: var(--accent-cyan);
    color: #000;
}

/* Callout */
.callout {
    padding: 20px 25px;
    border-radius: 12px;
    margin: 1.8rem 0;
    font-size: 0.95rem;
}

.callout.info {
    background: rgba(56, 189, 248, 0.08);
    border-right: 3px solid #38bdf8;
}

.callout.warning {
    background: rgba(245, 158, 11, 0.08);
    border-right: 3px solid #f59e0b;
}

/* Table */
.styled-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1.5rem 0;
    background: var(--bg-card);
    border-radius: 12px;
    overflow: hidden;
}

.styled-table th,
.styled-table td {
    padding: 12px 15px;
    border: 1px solid var(--border);
    text-align: right;
}

.styled-table th {
    background: var(--bg-secondary);
    color: var(--accent-cyan);
    font-weight: 600;
}

/* Tag Cloud - با لینک */
.tag-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 30px 0 20px;
}

.tag-cloud a {
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    padding: 6px 16px;
    border-radius: 25px;
    font-size: 0.8rem;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.tag-cloud a:hover {
    border-color: var(--accent-cyan);
    color: var(--accent-cyan);
    transform: translateY(-2px);
}

/* TOC Sidebar */
.toc {
    position: sticky;
    top: 100px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 25px;
}

.toc h3 {
    font-size: 1.1rem;
    color: var(--accent-cyan);
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border);
}

.toc ul {
    list-style: none;
    padding: 0;
}

.toc li {
    margin-bottom: 8px;
}

.toc a {
    color: var(--text-secondary);
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    display: block;
    padding: 4px 0;
}

.toc a:hover {
    color: var(--accent-cyan);
    padding-right: 8px;
}

/* Sidebar Widgets */
.sidebar-widget {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 25px;
}

.widget-title {
    font-size: 1rem;
    color: var(--text-primary);
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border);
}

/* Comments Section */
.comments-section {
    max-width: 820px;
    margin: 0 auto;
    padding: 30px 20px 50px;
    border-top: 1px solid var(--border);
}

.comment-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    transition: all 0.2s ease;
}

.comment-card:hover {
    border-color: var(--accent-cyan);
}

.comment-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-weight: bold;
    font-size: 1.2rem;
}

.comment-author {
    font-weight: 600;
    color: var(--text-primary);
}

.comment-date {
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.comment-content {
    color: var(--text-secondary);
    font-size: 0.9rem;
    line-height: 1.7;
    margin-top: 10px;
}

.comment-reply {
    margin-top: 12px;
}

.comment-reply a {
    color: var(--accent-cyan);
    font-size: 0.8rem;
    text-decoration: none;
}

.reply-box {
    margin-right: 50px;
    margin-top: 15px;
    padding-right: 15px;
    border-right: 2px solid var(--accent-cyan);
}

/* Comment Form */
.comment-form {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 30px;
    margin-top: 30px;
}

.comment-form h3 {
    font-size: 1.3rem;
    margin-bottom: 25px;
    color: var(--accent-cyan);
}

.form-group {
    margin-bottom: 20px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    background: var(--bg-secondary);
    border: 2px solid var(--border);
    border-radius: 12px;
    padding: 14px 18px;
    color: var(--text-primary);
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--accent-cyan);
    box-shadow: 0 0 0 3px rgba(0, 255, 255, 0.1);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: var(--text-secondary);
    opacity: 0.6;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.submit-btn {
    background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple));
    border: none;
    padding: 14px 35px;
    border-radius: 40px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 255, 255, 0.3);
    gap: 15px;
}

/* Post Navigation */
.post-navigation {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin: 40px 0 30px;
}

.nav-post {
    flex: 1;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 15px 20px;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 15px;
}

.nav-post:hover {
    border-color: var(--accent-cyan);
    transform: translateY(-3px);
}

.nav-post-img {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    object-fit: cover;
    flex-shrink: 0;
}

.nav-post-content {
    flex: 1;
}

.nav-post-label {
    font-size: 0.7rem;
    color: var(--accent-cyan);
    margin-bottom: 5px;
}

.nav-post-title {
    font-size: 0.9rem;
    color: var(--text-primary);
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Recent Posts Widget */
.recent-post-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
}

.recent-post-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.recent-post-img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid var(--accent-cyan);
}

.recent-post-info {
    flex: 1;
}

.recent-post-title {
    font-size: 0.85rem;
    color: var(--text-primary);
    text-decoration: none;
    display: block;
    line-height: 1.4;
    margin-bottom: 3px;
}

.recent-post-title:hover {
    color: var(--accent-cyan);
}

.recent-post-date {
    font-size: 0.65rem;
    color: var(--text-secondary);
}

/* Reply Indicator */
#reply-indicator {
    background: rgba(0, 255, 255, 0.1);
    border: 1px solid var(--accent-cyan);
    border-radius: 12px;
    padding: 12px 18px;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 992px) {
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .toc {
        position: static;
    }
    .blog-single-hero {
        min-height: 400px;
        padding: 80px 0 40px;
    }
}

@media (max-width: 768px) {
    .blog-meta {
        gap: 15px;
        padding: 8px 18px;
    }
    .blog-meta span {
        font-size: 0.75rem;
    }
    .blog-content-wrapper {
        padding: 30px 15px;
    }
    .blog-content {
        font-size: 0.95rem;
    }
    .blog-content h2 {
        font-size: 1.4rem;
    }
    .reply-box {
        margin-right: 20px;
    }
    .post-navigation {
        flex-direction: column;
    }
    .nav-post {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .blog-single-hero {
        min-height: 350px;
    }
    .section-title {
        font-size: 1.6rem;
    }
    .comment-form {
        padding: 20px;
    }
    .form-group input,
    .form-group textarea {
        padding: 12px 14px;
    }
}

.blog-grid {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 50px;
    align-items: start;
}

@media (max-width: 992px) {
    .blog-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@php
    $seoTitle = $post->meta_title ?: $post->title;
    $seoDesc = $post->meta_description ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($post->content))), 160);
    $seoImage = $post->featured_image ? asset('img/' . $post->featured_image) : asset('img/favicon.png');
@endphp
@if(!$post->is_published)
    @section('robots', 'noindex, nofollow')
@endif
@section('meta')
<title>{{ $seoTitle }} | شایان وب مستر</title>
<meta name="description" content="{{ $seoDesc }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $seoImage }}">
@if($post->published_at)
<meta property="article:published_time" content="{{ \Carbon\Carbon::parse($post->published_at)->toIso8601String() }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BlogPosting',
            'headline' => \Illuminate\Support\Str::limit($post->title, 110, ''),
            'description' => $seoDesc,
            'image' => $seoImage,
            'datePublished' => $post->published_at ? \Carbon\Carbon::parse($post->published_at)->toIso8601String() : optional($post->created_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at)->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => 'شایان مرادی'],
            'publisher' => ['@id' => url('/') . '#organization'],
            'mainEntityOfPage' => url()->current(),
            'inLanguage' => 'fa-IR',
            'keywords' => $post->tags,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'خانه', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'مقالات', 'item' => route('blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => url()->current()],
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endsection

<div class="reading-progress" id="readingProgress"></div>

<!-- Hero Section -->
<section class="blog-single-hero">
    <div class="container">
        <div data-aos="fade-up">
            <div class="section-badge">
                <i class="fas fa-brain"></i> آموزش تخصصی
            </div>
            <h1 class="section-title">{{ $post->title }}</h1>
            <div class="blog-meta">
                <span><i class="fas fa-user"></i> شایان مرادی</span>
                <span><i class="fas fa-calendar"></i> {{ $post->published_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($post->published_at))->format('j F Y') : 'منتشر نشده' }}</span>
                <span><i class="fas fa-comment"></i> {{ $comments->count() }} نظر</span>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="section">
    <div class="container">
        <div class="blog-grid">
            <!-- Left Column - Content -->
            <div>
                <div class="blog-content-wrapper">
                    <article class="blog-content">
                        {!! $post->content !!}
                    </article>

                    <!-- Tag Cloud with Links -->
                    @if(!empty($post->tags))
                    <div class="tag-cloud">
                        @foreach(explode(',', $post->tags) as $tag)
                            <a href="{{ route('blog.tag', ['tag' => trim($tag)]) }}">
                                <i class="fas fa-tag"></i> {{ trim($tag) }}
                            </a>
                        @endforeach
                    </div>
                    @endif

                    <!-- Post Navigation with Images -->
                    @if(isset($previous) || isset($next))
                    <div class="post-navigation">
                        @if(isset($previous))
                        <a href="{{ url('blog/blogDetail/'.$previous->slug) }}" class="nav-post">
                            <img src="{{ asset('img/'.$previous->featured_image) }}" alt="{{ $previous->title }}" class="nav-post-img">
                            <div class="nav-post-content">
                                <div class="nav-post-label"><i class="fas fa-arrow-right"></i> قبلی</div>
                                <div class="nav-post-title">{{ Str::limit($previous->title, 45) }}</div>
                            </div>
                        </a>
                        @endif
                        @if(isset($next))
                        <a href="{{ url('blog/blogDetail/'.$next->slug) }}" class="nav-post">
                            <div class="nav-post-content" style="text-align: left;">
                                <div class="nav-post-label">بعدی <i class="fas fa-arrow-left"></i></div>
                                <div class="nav-post-title">{{ Str::limit($next->title, 45) }}</div>
                            </div>
                            <img src="{{ asset('img/'.$next->featured_image) }}" alt="{{ $next->title }}" class="nav-post-img">
                        </a>
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Comments Section -->
                <div class="comments-section">
                    <h3 style="font-size: 1.3rem; margin-bottom: 20px; color: var(--accent-cyan);">
                        <i class="fas fa-comments"></i> {{ $comments->count() }} کامنت
                    </h3>

                    @foreach($comments as $comment)
                    <div class="comment-card">
                        <div style="display: flex; gap: 15px;">
                            <div class="comment-avatar">
                                {{ substr($comment->name, 0, 1) }}
                            </div>
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; margin-bottom: 5px;">
                                    <strong class="comment-author">{{ $comment->name }}</strong>
                                    <span class="comment-date">{{ $comment->created_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($comment->created_at))->format('j F Y') : '' }}</span>
                                </div>
                                <div class="comment-content">{{ $comment->content }}</div>
                                <div class="comment-reply">
                                    <a href="#" class="reply-btn" data-id="{{ $comment->id }}" data-name="{{ $comment->name }}">
                                        <i class="fas fa-reply"></i> پاسخ
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if($comment->replies && $comment->replies->count() > 0)
                            @foreach($comment->replies as $reply)
                            <div class="reply-box">
                                <div style="display: flex; gap: 12px;">
                                    <div class="comment-avatar" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                        {{ substr($reply->name, 0, 1) }}
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                                            <strong class="comment-author">{{ $reply->name }}</strong>
                                            <span class="comment-date">{{ $reply->created_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($reply->created_at))->format('j F Y') : '' }}</span>
                                        </div>
                                        <div class="comment-content" style="font-size: 0.85rem;">{{ $reply->content }}</div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                    @endforeach

                    <!-- Comment Form -->
                    <div class="comment-form">
                        <h3><i class="fas fa-pen"></i> نظر خود را بنویسید</h3>
                        
                        <div id="reply-indicator" style="display: none;">
                            <i class="fas fa-reply"></i> در حال پاسخ به <strong id="reply-to-name"></strong>
                            <a href="#" id="cancel-reply" style="color: var(--accent-cyan); margin-right: 15px;">لغو</a>
                        </div>

                        <form action="{{ route('insertComment') }}" method="POST">
                            @csrf
                            <input type="hidden" name="blog_post_id" value="{{ $post->id }}">
                            <input type="hidden" name="parent_id" id="parent_id" value="">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="نام شما" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="ایمیل شما" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea name="content" rows="5" placeholder="متن کامنت..." required></textarea>
                            </div>
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i> ارسال کامنت
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div>
                <!-- Table of Contents -->
                @if($post->toc)
                <div class="toc" data-aos="fade-left">
                    <h3><i class="fas fa-list"></i> فهرست مطالب</h3>
                    <ul>
                        {!! $post->toc !!}
                    </ul>
                </div>
                @endif

                <!-- Author Widget -->
                <div class="sidebar-widget" data-aos="fade-left" data-aos-delay="100">
                    <h3 class="widget-title"><i class="fas fa-user-circle"></i> درباره نویسنده</h3>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <img src="{{ asset('img/whitelogo.png') }}" alt="author" style="width: 55px; height: 55px; border-radius: 50%; border: 2px solid var(--accent-cyan);">
                        <div>
                            <strong style="color: var(--text-primary);">شایان مرادی</strong>
                            <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 5px;">توسعه‌دهنده و متخصص هوش مصنوعی</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Posts Widget with Circle Images -->
                <div class="sidebar-widget" data-aos="fade-left" data-aos-delay="200">
                    <h3 class="widget-title"><i class="fas fa-clock"></i> پست های اخیر</h3>
                    @foreach($lastPost as $last)
                    <div class="recent-post-item">
                        <img src="{{ asset('img/'.$last->featured_image) }}" alt="{{ $last->title }}" class="recent-post-img">
                        <div class="recent-post-info">
                            <a href="{{ url('blog/blogDetail/'.$last->slug) }}" class="recent-post-title">
                                {{ Str::limit($last->title, 40) }}
                            </a>
                            <div class="recent-post-date">
                                <i class="fas fa-calendar"></i> {{ $last->published_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($last->published_at))->format('j F Y') : '' }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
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
// AOS
AOS.init({ once: true, duration: 600, offset: 80 });

// Reading Progress
function updateReadingProgress() {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    const progressBar = document.getElementById("readingProgress");
    if(progressBar) progressBar.style.width = scrolled + "%";
}
window.addEventListener('scroll', updateReadingProgress);

// Copy Code
window.copyToClipboard = function(btn) {
    const codeBlock = btn.closest('.code-block').querySelector('pre');
    const text = codeBlock.textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> کپی شد';
        setTimeout(() => btn.innerHTML = originalText, 1500);
    });
}

// Reply System
document.querySelectorAll('.reply-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.dataset.id;
        const name = this.dataset.name;
        document.getElementById('parent_id').value = id;
        document.getElementById('reply-to-name').innerHTML = name;
        document.getElementById('reply-indicator').style.display = 'block';
        document.querySelector('.comment-form').scrollIntoView({ behavior: 'smooth' });
    });
});

const cancelReply = document.getElementById('cancel-reply');
if(cancelReply) {
    cancelReply.addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('parent_id').value = '';
        document.getElementById('reply-indicator').style.display = 'none';
    });
}

// Table of Contents Smooth Scroll
document.querySelectorAll('.toc a').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = this.getAttribute('href');
        const element = document.querySelector(target);
        if(element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>
@endsection