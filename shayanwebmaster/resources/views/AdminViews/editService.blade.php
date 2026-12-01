@extends('layouts.admin')

@section('title', 'ویرایش خدمت')
@section('page-title', 'ویرایش خدمت')
@section('page-subtitle', $service->title)

@section('actions')
    <a href="{{ route('service.show', $service->slug) }}" class="btn btn-ghost" target="_blank" rel="noopener"><i class="fa-solid fa-eye"></i> مشاهده</a>
    <a href="{{ route('services') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('updateService') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <input type="hidden" name="id" value="{{ $service->id }}">
            <div class="field">
                <label for="title">عنوان خدمت</label>
                <input type="text" class="input" id="title" name="title" value="{{ old('title', $service->title) }}" required minlength="3">
                <span class="hint">تغییر عنوان، آدرس صفحه خدمت را هم تغییر می‌دهد.</span>
            </div>
            <div class="field">
                <label for="image">تصویر جدید (اختیاری)</label>
                <input type="file" class="input" id="image" name="image" accept="image/*" data-preview="#preview">
                <img id="preview" class="preview" src="{{ asset('img/' . $service->image) }}" alt="">
            </div>
            <div class="field full">
                <label for="description">توضیحات</label>
                <textarea id="description" name="description" class="textarea" data-editor="jodit">{{ old('description', $service->description) }}</textarea>
            </div>
            <div class="form-actions full">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> ذخیره تغییرات</button>
                <a href="{{ route('services') }}" class="btn btn-ghost">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection

@include('AdminViews.partials.jodit')
