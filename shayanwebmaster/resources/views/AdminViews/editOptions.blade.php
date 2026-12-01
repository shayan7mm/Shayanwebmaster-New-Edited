@extends('layouts.admin')

@section('title', 'ویرایش اطلاعات سایت')
@section('page-title', 'ویرایش اطلاعات سایت')

@section('actions')
    <a href="{{ route('admin') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('updateOptions') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <input type="hidden" name="id" value="{{ $options->id }}">

            <div class="field">
                <label for="email">ایمیل</label>
                <input type="email" class="input ltr" id="email" name="email" value="{{ old('email', $options->email) }}">
            </div>
            <div class="field">
                <label for="phone">تلفن</label>
                <input type="text" class="input ltr" id="phone" name="phone" value="{{ old('phone', $options->phone) }}">
            </div>
            <div class="field full">
                <label for="address">آدرس</label>
                <textarea class="textarea" id="address" name="address" rows="3">{{ old('address', $options->address) }}</textarea>
            </div>

            <div class="field">
                <label for="profileImage">تصویر اول</label>
                <input type="file" class="input" id="profileImage" name="profileImage" accept="image/*" data-preview="#previewProfile">
                <img id="previewProfile" class="preview" src="{{ $options->profileImage ? asset('img/' . $options->profileImage) : '' }}" alt="">
            </div>
            <div class="field">
                <label for="secondImage">تصویر دوم</label>
                <input type="file" class="input" id="secondImage" name="secondImage" accept="image/*" data-preview="#previewSecond">
                <img id="previewSecond" class="preview" src="{{ $options->secondImage ? asset('img/' . $options->secondImage) : '' }}" alt="">
            </div>

            <div class="form-actions full">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> ذخیره تغییرات</button>
                <a href="{{ route('admin') }}" class="btn btn-ghost">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
