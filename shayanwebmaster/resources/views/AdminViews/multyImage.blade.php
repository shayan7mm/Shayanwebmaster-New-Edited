@extends('layouts.admin')

@section('title', 'افزودن تصویر به آلبوم')
@section('page-title', 'افزودن تصویر به آلبوم نمونه کار')

@section('actions')
    <a href="{{ route('DeleteMultyImage') }}" class="btn btn-secondary"><i class="fa-solid fa-images"></i> مشاهده آلبوم‌ها</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('insertMultyImage') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <div class="field">
                <label for="nemonekar_id">نمونه کار</label>
                <select class="select" id="nemonekar_id" name="nemonekar_id" required>
                    <option value="">انتخاب نمونه کار</option>
                    @foreach ($nemonekars as $item)
                        <option value="{{ $item->id }}" @selected(old('nemonekar_id') == $item->id)>{{ $item->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="alt_image">متن جایگزین تصویر (alt)</label>
                <input type="text" class="input" id="alt_image" name="alt_image" value="{{ old('alt_image') }}" placeholder="مثلاً: صفحه اصلی سایت فروشگاهی">
                <span class="hint">برای سئو و دسترسی‌پذیری، تصویر را کوتاه توصیف کنید.</span>
            </div>
            <div class="field full">
                <label for="image">تصویر</label>
                <input type="file" class="input" id="image" name="image" accept="image/*" required data-preview="#preview">
                <img id="preview" class="preview" alt="">
            </div>
            <div class="form-actions full">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن تصویر</button>
            </div>
        </form>
    </div>
</div>
@endsection
