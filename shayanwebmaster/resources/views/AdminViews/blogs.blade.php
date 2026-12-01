@extends('layouts.admin')

@section('title', 'مقالات')
@section('page-title', 'مدیریت مقالات')
@section('page-subtitle', $post->count() . ' مقاله')

@section('actions')
    <a href="{{ route('adminBlogs') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> مقاله جدید</a>
@endsection

@section('content')
<div class="card">
    @if ($post->isEmpty())
        <div class="empty">
            <i class="fa-solid fa-newspaper"></i>
            هنوز مقاله‌ای نوشته نشده است.
            <div><a href="{{ route('adminBlogs') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> مقاله جدید</a></div>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>تصویر</th><th>عنوان</th><th>وضعیت</th><th>تاریخ انتشار</th><th>نویسنده</th><th>عملیات</th></tr>
                </thead>
                <tbody>
                    @foreach ($post->sortByDesc('created_at') as $blog)
                        <tr>
                            <td>
                                @if ($blog->featured_image)
                                    <img src="{{ asset('img/' . $blog->featured_image) }}" class="thumb" alt="" loading="lazy">
                                @else
                                    <span class="thumb" style="display:grid;place-items:center;"><i class="fa-solid fa-image muted"></i></span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $blog->title }}</strong>
                                <div class="muted ltr" style="font-size: 12px;">{{ $blog->slug }}</div>
                            </td>
                            <td>
                                @if ($blog->is_published)
                                    <span class="badge badge-success">منتشرشده</span>
                                @else
                                    <span class="badge badge-warning">پیش‌نویس</span>
                                @endif
                            </td>
                            <td class="nowrap">
                                {{ $blog->published_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($blog->published_at))->format('Y/m/d') : '—' }}
                            </td>
                            <td class="nowrap">{{ optional($blog->author)->name ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ $blog->is_published ? route('blogDetail', $blog->slug) : route('blog.show', $blog->slug) }}" class="btn btn-ghost btn-sm" @if ($blog->is_published) target="_blank" rel="noopener" @endif><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('editBlog', ['id' => $blog->id]) }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-pen-to-square"></i> ویرایش</a>
                                    @include('AdminViews.partials.delete-button', ['action' => route('deleteBlog', ['id' => $blog->id]), 'confirm' => 'از حذف این مقاله مطمئن هستید؟'])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
