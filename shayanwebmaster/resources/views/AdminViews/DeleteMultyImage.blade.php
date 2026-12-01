@extends('layouts.admin')

@section('title', 'آلبوم تصاویر')
@section('page-title', 'آلبوم تصاویر نمونه کارها')
@section('page-subtitle', $multyImages->count() . ' تصویر')

@section('actions')
    <a href="{{ route('multyImage') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن تصویر</a>
@endsection

@section('content')
@php $titles = $nemonekars->pluck('title', 'id'); @endphp

@forelse ($multyImages->groupBy('nemonekar_id') as $nemonekarId => $images)
    <div class="card">
        <div class="card-header">
            <h2>{{ $titles[$nemonekarId] ?? 'بدون نمونه کار' }}</h2>
            <span class="badge badge-muted">{{ $images->count() }} تصویر</span>
        </div>
        <div class="card-body">
            <div class="gallery">
                @foreach ($images as $image)
                    <div class="gallery-item">
                        <img src="{{ asset('img/' . $image->image) }}" alt="{{ $image->alt_image }}" loading="lazy">
                        <div class="gallery-meta">
                            <span class="muted" title="{{ $image->alt_image }}">{{ \Illuminate\Support\Str::limit($image->alt_image ?: 'بدون alt', 24) }}</span>
                            @include('AdminViews.partials.delete-button', ['action' => route('deleteMulty', ['id' => $image->id]), 'confirm' => 'از حذف این تصویر مطمئن هستید؟', 'label' => ''])
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@empty
    <div class="card">
        <div class="empty">
            <i class="fa-solid fa-images"></i>
            هنوز تصویری در آلبوم‌ها نیست.
            <div><a href="{{ route('multyImage') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن تصویر</a></div>
        </div>
    </div>
@endforelse
@endsection
