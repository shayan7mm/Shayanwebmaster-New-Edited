@extends('layouts.admin')

@section('title', 'داشبورد')
@section('page-title', 'داشبورد')
@section('page-subtitle', 'خلاصه وضعیت سایت')

@section('content')
<div class="grid grid-4">
    @foreach ($stats as $stat)
        <a href="{{ route($stat['route']) }}" class="stat">
            <span class="stat-icon {{ $stat['tone'] ?? '' }}"><i class="fa-solid {{ $stat['icon'] }}"></i></span>
            <div>
                <div class="stat-value">{{ number_format($stat['value']) }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
        </a>
    @endforeach
</div>

<div class="grid grid-2" style="margin-top: 20px;">
    @forelse ($options as $option)
        <div class="card">
            <div class="card-header">
                <h2><i class="fa-solid fa-circle-info"></i> اطلاعات سایت</h2>
                <a href="{{ route('editOptions', ['id' => $option->id]) }}" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-pen-to-square"></i> ویرایش
                </a>
            </div>
            <div class="card-body">
                <dl class="info-list">
                    <div class="info-row"><dt>آدرس</dt><dd>{{ $option->address ?: '—' }}</dd></div>
                    <div class="info-row"><dt>تلفن</dt><dd class="ltr">{{ $option->phone ?: '—' }}</dd></div>
                    <div class="info-row"><dt>ایمیل</dt><dd class="ltr">{{ $option->email ?: '—' }}</dd></div>
                </dl>
            </div>
        </div>
    @empty
        <div class="card"><div class="empty"><i class="fa-solid fa-circle-info"></i>اطلاعات سایت ثبت نشده است.</div></div>
    @endforelse

    <div class="card">
        <div class="card-header"><h2><i class="fa-solid fa-bolt"></i> دسترسی سریع</h2></div>
        <div class="card-body actions">
            <a href="{{ route('adminBlogs') }}" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> مقاله جدید</a>
            <a href="{{ route('addNemonekar') }}" class="btn btn-secondary"><i class="fa-solid fa-briefcase"></i> نمونه کار جدید</a>
            <a href="{{ route('addService') }}" class="btn btn-secondary"><i class="fa-solid fa-layer-group"></i> خدمت جدید</a>
            <a href="{{ route('multyImage') }}" class="btn btn-secondary"><i class="fa-solid fa-images"></i> افزودن تصویر به آلبوم</a>
        </div>
    </div>
</div>
@endsection
