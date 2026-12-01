@extends('layouts.admin')

@section('title', 'کاربران')
@section('page-title', 'کاربران ثبت‌نام‌شده')
@section('page-subtitle', $user->count() . ' کاربر')

@section('content')
@php $codes = $second->keyBy('user_id'); @endphp

<div class="card">
    @if ($user->isEmpty())
        <div class="empty"><i class="fa-solid fa-users"></i>هنوز کاربری ثبت‌نام نکرده است.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>نام</th><th>ایمیل</th><th>تاریخ ثبت‌نام</th><th>کد معرف</th><th>سفارش با این کد</th><th>حذف</th></tr>
                </thead>
                <tbody>
                    @foreach ($user->sortByDesc('created_at') as $member)
                        @php $code = optional($codes->get($member->id))->code; @endphp
                        <tr>
                            <td class="nowrap"><strong>{{ $member->name }}</strong></td>
                            <td><a href="mailto:{{ $member->email }}" class="ltr">{{ $member->email }}</a></td>
                            <td class="nowrap">{{ $member->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($member->created_at)->format('Y/m/d H:i') : '—' }}</td>
                            <td class="ltr">{{ $code ?? '—' }}</td>
                            <td>{{ $code ? $sefaresh->where('presentor_code', $code)->count() : '—' }}</td>
                            <td>
                                @if ($member->id !== auth()->id())
                                    @include('AdminViews.partials.delete-button', ['action' => route('deleteUser', ['id' => $member->id]), 'confirm' => 'از حذف کاربر ' . $member->name . ' مطمئن هستید؟', 'label' => ''])
                                @else
                                    <span class="badge badge-muted">شما</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
