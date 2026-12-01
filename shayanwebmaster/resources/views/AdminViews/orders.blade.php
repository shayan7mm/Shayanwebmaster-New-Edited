@extends('layouts.admin')

@section('title', 'سفارشات')
@section('page-title', 'مدیریت سفارشات')
@section('page-subtitle', $sefaresh->count() . ' سفارش')

@section('content')
@php
    $usersById = $user->keyBy('id');
    $codeOwners = $second->keyBy('code');
    $serviceFields = ['logo_design', 'coding', 'graphic_design', 'wordpress', 'seo', 'instagram', 'digital_package'];
@endphp

<div class="card">
    @if ($sefaresh->isEmpty())
        <div class="empty"><i class="fa-solid fa-cart-shopping"></i>هنوز سفارشی ثبت نشده است.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>تاریخ</th><th>شماره تماس</th><th>خدمات درخواستی</th><th>توضیحات</th><th>معرف</th><th>حذف</th></tr>
                </thead>
                <tbody>
                    @foreach ($sefaresh->sortByDesc('created_at') as $item)
                        @php
                            $owner = $item->presentor_code ? $codeOwners->get($item->presentor_code) : null;
                            $ownerUser = $owner ? $usersById->get($owner->user_id) : null;
                        @endphp
                        <tr>
                            <td class="nowrap">{{ $item->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($item->created_at)->format('Y/m/d H:i') : '—' }}</td>
                            <td class="nowrap"><a href="tel:{{ $item->phone }}" class="ltr">{{ $item->phone }}</a></td>
                            <td>
                                <div class="chips">
                                    @forelse (array_filter(array_map(fn ($f) => $item->$f, $serviceFields)) as $label)
                                        <span class="chip">{{ $label }}</span>
                                    @empty
                                        <span class="muted">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td><div class="cell-clamp" title="{{ $item->describtion }}">{{ $item->describtion ?: '—' }}</div></td>
                            <td class="nowrap">
                                @if ($item->presentor_code)
                                    {{ $ownerUser->name ?? 'کد نامعتبر' }}
                                    <div class="muted ltr" style="font-size: 12px;">{{ $item->presentor_code }}</div>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td>
                                @include('AdminViews.partials.delete-button', ['action' => route('deleteSefaresh', ['id' => $item->id]), 'confirm' => 'از حذف این سفارش مطمئن هستید؟', 'label' => ''])
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
