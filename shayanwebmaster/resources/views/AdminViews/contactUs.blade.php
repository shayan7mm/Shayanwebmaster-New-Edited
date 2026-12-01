@extends('layouts.admin')

@section('title', 'پیام‌های کاربران')
@section('page-title', 'پیام‌های فرم تماس')
@section('page-subtitle', $contactUs->count() . ' پیام')

@section('content')
<div class="card">
    @if ($contactUs->isEmpty())
        <div class="empty"><i class="fa-solid fa-envelope-open-text"></i>هنوز پیامی دریافت نشده است.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>فرستنده</th><th>تماس</th><th>موضوع</th><th>پیام</th><th>تاریخ</th><th>حذف</th></tr>
                </thead>
                <tbody>
                    @foreach ($contactUs->sortByDesc('created_at') as $contact)
                        <tr>
                            <td class="nowrap"><strong>{{ $contact->name }}</strong></td>
                            <td class="nowrap">
                                <a href="tel:{{ $contact->PhoneNumber }}" class="ltr">{{ $contact->PhoneNumber }}</a>
                                @if ($contact->email)
                                    <div><a href="mailto:{{ $contact->email }}" class="muted ltr" style="font-size: 12px;">{{ $contact->email }}</a></div>
                                @endif
                            </td>
                            <td>{{ $contact->subject }}</td>
                            <td><div class="cell-clamp" title="{{ $contact->message }}">{{ $contact->message }}</div></td>
                            <td class="nowrap">{{ $contact->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($contact->created_at)->format('Y/m/d H:i') : '—' }}</td>
                            <td>
                                @include('AdminViews.partials.delete-button', ['action' => route('deleteContact', ['id' => $contact->id]), 'confirm' => 'از حذف این پیام مطمئن هستید؟', 'label' => ''])
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
