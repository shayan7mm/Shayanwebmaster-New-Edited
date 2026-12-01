@extends('layouts.admin')

@section('title', 'پیش‌نمایش مقاله')
@section('page-title', 'پیش‌نمایش مقاله')
@section('page-subtitle', $post->is_published ? 'منتشرشده' : 'پیش‌نویس، برای عموم نمایش داده نمی‌شود')

@section('actions')
    <a href="{{ route('editBlog', ['id' => $post->id]) }}" class="btn btn-secondary"><i class="fa-solid fa-pen-to-square"></i> ویرایش</a>
    <a href="{{ route('blogs') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <article class="article">
            <h2 style="font-size: 26px; margin-bottom: 8px;">{{ $post->title }}</h2>
            <p class="muted" style="margin: 0 0 20px;">
                {{ optional($post->author)->name ?? 'شایان مرادی' }}
                @if ($post->published_at)
                    · {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($post->published_at))->format('Y/m/d') }}
                @endif
            </p>

            @if ($post->featured_image)
                <img src="{{ asset('img/' . $post->featured_image) }}" alt="{{ $post->title }}" class="cover">
            @endif

            <div class="article-body">{!! $post->content !!}</div>

            @if ($post->tags)
                <div class="chips" style="margin-top: 24px;">
                    @foreach (array_filter(array_map('trim', explode(',', $post->tags))) as $tag)
                        <span class="chip">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </article>
    </div>
</div>
@endsection
