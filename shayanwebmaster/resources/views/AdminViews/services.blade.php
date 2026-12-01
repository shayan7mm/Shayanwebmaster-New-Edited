@extends('layouts.admin')

@section('title', 'خدمات')
@section('page-title', 'مدیریت خدمات')
@section('page-subtitle', $services->count() . ' خدمت')

@section('actions')
    <a href="{{ route('addService') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن خدمت</a>
@endsection

@section('content')
<div class="card">
    @if ($services->isEmpty())
        <div class="empty">
            <i class="fa-solid fa-layer-group"></i>
            هنوز خدمتی ثبت نشده است.
            <div><a href="{{ route('addService') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن خدمت</a></div>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>تصویر</th><th>عنوان</th><th>اسلاگ</th><th>عملیات</th></tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td><img src="{{ asset('img/' . $service->image) }}" class="thumb" alt="" loading="lazy"></td>
                            <td><strong>{{ $service->title }}</strong></td>
                            <td class="muted ltr">{{ $service->slug }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('service.show', $service->slug) }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener"><i class="fa-solid fa-eye"></i> مشاهده</a>
                                    <a href="{{ route('editService', $service->id) }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-pen-to-square"></i> ویرایش</a>
                                    @include('AdminViews.partials.delete-button', ['action' => route('deleteService', $service->id), 'confirm' => 'از حذف این خدمت مطمئن هستید؟'])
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
