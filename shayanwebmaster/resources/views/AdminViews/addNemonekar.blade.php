@extends('layouts.admin')

@section('title', 'افزودن نمونه کار')
@section('page-title', 'افزودن نمونه کار')

@section('actions')
    <a href="{{ route('nemonekar') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('insertNemonekar') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <div class="field">
                <label for="title">عنوان</label>
                <input type="text" class="input" id="title" name="title" value="{{ old('title') }}" required minlength="3">
            </div>
            <div class="field">
                <label for="service_id">خدمت</label>
                <select name="service_id" id="service_id" class="select">
                    <option value="">انتخاب خدمت</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field full">
                <label for="image">تصویر اصلی</label>
                <input type="file" class="input" id="image" name="image" accept="image/*" required data-preview="#preview">
                <img id="preview" class="preview" alt="">
            </div>
            <div class="field full">
                <label for="describtion">توضیحات</label>
                <textarea name="describtion" id="describtion" class="textarea" data-editor="jodit">{{ old('describtion') }}</textarea>
            </div>
            <div class="form-actions full">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> ذخیره</button>
                <a href="{{ route('nemonekar') }}" class="btn btn-ghost">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection

@include('AdminViews.partials.jodit')
