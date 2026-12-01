@extends('layouts.admin')

@section('title', 'افزودن خدمت')
@section('page-title', 'افزودن خدمت جدید')

@section('actions')
    <a href="{{ route('services') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('insertService') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <div class="field">
                <label for="title">عنوان خدمت</label>
                <input type="text" class="input" id="title" name="title" value="{{ old('title') }}" required minlength="3">
            </div>
            <div class="field">
                <label for="image">تصویر</label>
                <input type="file" class="input" id="image" name="image" accept="image/*" required data-preview="#preview">
                <img id="preview" class="preview" alt="">
            </div>
            <div class="field full">
                <label for="description">توضیحات</label>
                <textarea id="description" name="description" class="textarea" data-editor="jodit">{{ old('description') }}</textarea>
            </div>
            <div class="form-actions full">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> ذخیره خدمت</button>
                <a href="{{ route('services') }}" class="btn btn-ghost">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection

@include('AdminViews.partials.jodit')
