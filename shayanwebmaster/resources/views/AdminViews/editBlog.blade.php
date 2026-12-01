@extends('layouts.admin')

@section('title', 'ویرایش مقاله')
@section('page-title', 'ویرایش مقاله')
@section('page-subtitle', $post->title)

@section('actions')
    @if ($post->is_published)
        <a href="{{ route('blogDetail', $post->slug) }}" class="btn btn-ghost" target="_blank" rel="noopener"><i class="fa-solid fa-eye"></i> مشاهده در سایت</a>
    @else
        <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-ghost"><i class="fa-solid fa-eye"></i> پیش‌نمایش</a>
    @endif
    <a href="{{ route('blogs') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
<form action="{{ route('updateBlog') }}" method="POST" enctype="multipart/form-data" class="grid grid-3">
    @csrf
    <input type="hidden" name="id" value="{{ $post->id }}">

    <div class="card span-2">
        <div class="card-body form-grid">
            <div class="field full">
                <label for="title">عنوان مقاله</label>
                <input type="text" class="input" id="title" name="title" value="{{ old('title', $post->title) }}" required maxlength="255">
            </div>
            <div class="field full">
                <label for="slug">اسلاگ (آدرس مقاله)</label>
                <input type="text" class="input" id="slug" name="slug" value="{{ old('slug', $post->slug) }}">
                <span class="hint">تغییر اسلاگ آدرس مقاله را عوض می‌کند و لینک‌های قبلی از کار می‌افتند.</span>
            </div>
            <div class="field full">
                <label for="content">محتوا</label>
                <textarea id="content" name="content" class="textarea" data-editor="ckeditor">{{ old('content', $post->content) }}</textarea>
            </div>
        </div>
    </div>

    <div class="grid" style="align-content: start;">
        <div class="card">
            <div class="card-header">
                <h2>انتشار</h2>
                @if ($post->is_published)
                    <span class="badge badge-success">منتشرشده</span>
                @else
                    <span class="badge badge-warning">پیش‌نویس</span>
                @endif
            </div>
            <div class="card-body form-grid">
                <label class="check full"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> منتشر شود</label>
                <div class="field full">
                    <label for="featured_image">تصویر شاخص</label>
                    <input type="file" class="input" id="featured_image" name="featured_image" accept="image/*" data-preview="#preview">
                    <img id="preview" class="preview" src="{{ $post->featured_image ? asset('img/' . $post->featured_image) : '' }}" alt="">
                </div>
                <div class="form-actions full">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> ذخیره تغییرات</button>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>سئو</h2></div>
            <div class="card-body form-grid">
                <div class="field full">
                    <label for="meta_title">عنوان متا</label>
                    <input type="text" class="input" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" maxlength="255">
                </div>
                <div class="field full">
                    <label for="meta_description">توضیحات متا</label>
                    <textarea id="meta_description" name="meta_description" class="textarea" rows="3" style="min-height: 90px;">{{ old('meta_description', $post->meta_description) }}</textarea>
                </div>
                <div class="field full">
                    <label for="focus_keyword">کلمه کلیدی اصلی</label>
                    <input type="text" class="input" id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword', $post->focus_keyword) }}">
                </div>
                <div class="field full">
                    <label for="tags">برچسب‌ها</label>
                    <input type="text" class="input" id="tags" name="tags" value="{{ old('tags', $post->tags) }}" placeholder="با , یا ، جدا کنید">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@include('AdminViews.partials.ckeditor')
