@extends('layouts.admin')

@section('title', 'نوشتن مقاله')
@section('page-title', 'نوشتن مقاله جدید')

@section('actions')
    <a href="{{ route('blogs') }}" class="btn btn-ghost"><i class="fa-solid fa-newspaper"></i> همه مقالات</a>
@endsection

@section('content')
<form action="{{ route('insertBlog') }}" method="POST" enctype="multipart/form-data" class="grid grid-3">
    @csrf
    <div class="card span-2">
        <div class="card-body form-grid">
            <div class="field full">
                <label for="title">عنوان مقاله</label>
                <input type="text" class="input" id="title" name="title" value="{{ old('title') }}" required maxlength="255">
            </div>
            <div class="field full">
                <label for="slug">اسلاگ (آدرس مقاله)</label>
                <input type="text" class="input" id="slug" name="slug" value="{{ old('slug') }}" placeholder="اگر خالی بماند از عنوان ساخته می‌شود">
            </div>
            <div class="field full">
                <label for="content">محتوا</label>
                <textarea id="content" name="content" class="textarea" data-editor="ckeditor">{{ old('content') }}</textarea>
            </div>
        </div>
    </div>

    <div class="grid" style="align-content: start;">
        <div class="card">
            <div class="card-header"><h2>انتشار</h2></div>
            <div class="card-body form-grid">
                <label class="check full"><input type="checkbox" name="is_published" value="1" @checked(old('is_published'))> منتشر شود</label>
                <div class="field full">
                    <label for="featured_image">تصویر شاخص</label>
                    <input type="file" class="input" id="featured_image" name="featured_image" accept="image/*" data-preview="#preview">
                    <img id="preview" class="preview" alt="">
                </div>
                <div class="form-actions full">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> ایجاد مقاله</button>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>سئو</h2></div>
            <div class="card-body form-grid">
                <div class="field full">
                    <label for="meta_title">عنوان متا</label>
                    <input type="text" class="input" id="meta_title" name="meta_title" value="{{ old('meta_title') }}" maxlength="255">
                    <span class="hint">بهتر است کمتر از ۶۰ کاراکتر باشد.</span>
                </div>
                <div class="field full">
                    <label for="meta_description">توضیحات متا</label>
                    <textarea id="meta_description" name="meta_description" class="textarea" rows="3" style="min-height: 90px;">{{ old('meta_description') }}</textarea>
                    <span class="hint">بهتر است بین ۱۲۰ تا ۱۶۰ کاراکتر باشد.</span>
                </div>
                <div class="field full">
                    <label for="focus_keyword">کلمه کلیدی اصلی</label>
                    <input type="text" class="input" id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword') }}">
                </div>
                <div class="field full">
                    <label for="tags">برچسب‌ها</label>
                    <input type="text" class="input" id="tags" name="tags" value="{{ old('tags') }}" placeholder="با , یا ، جدا کنید">
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@include('AdminViews.partials.ckeditor')
