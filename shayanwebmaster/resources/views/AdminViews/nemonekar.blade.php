@extends('layouts.admin')

@section('title', 'نمونه کارها')
@section('page-title', 'مدیریت نمونه کارها')
@section('page-subtitle', $nemonekars->count() . ' نمونه کار')

@section('actions')
    <a href="{{ route('multyImage') }}" class="btn btn-secondary"><i class="fa-solid fa-images"></i> افزودن تصویر به آلبوم</a>
    <a href="{{ route('addNemonekar') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن نمونه کار</a>
@endsection

@section('content')
<div class="card">
    @if ($nemonekars->isEmpty())
        <div class="empty">
            <i class="fa-solid fa-briefcase"></i>
            هنوز نمونه کاری ثبت نشده است.
            <div><a href="{{ route('addNemonekar') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> افزودن نمونه کار</a></div>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>تصویر</th><th>عنوان</th><th>خدمت</th><th>توضیحات</th><th>عملیات</th></tr>
                </thead>
                <tbody>
                    @foreach ($nemonekars->sortByDesc('created_at') as $item)
                        <tr>
                            <td><img src="{{ asset('img/' . $item->image) }}" class="thumb" alt="" loading="lazy"></td>
                            <td><strong>{{ $item->title }}</strong></td>
                            <td class="nowrap">{{ optional($item->service)->title ?? '—' }}</td>
                            <td><div class="cell-clamp">{{ \Illuminate\Support\Str::limit(strip_tags($item->describtion), 220) }}</div></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('singleNemone', $item->id) }}" class="btn btn-ghost btn-sm" target="_blank" rel="noopener"><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('editNemonekar', ['id' => $item->id]) }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-pen-to-square"></i> ویرایش</a>
                                    @include('AdminViews.partials.delete-button', ['action' => route('deleteNemonekar', ['id' => $item->id]), 'confirm' => 'از حذف این نمونه کار مطمئن هستید؟'])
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
