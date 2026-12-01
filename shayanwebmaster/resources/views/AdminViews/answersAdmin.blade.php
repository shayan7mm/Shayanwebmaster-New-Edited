@extends('layouts.admin')

@section('title', 'تحلیل کسب و کار')
@section('page-title', 'تحلیل کسب و کار کاربران')

@php
    $answeredIds = $answers->pluck('question_id')->map(fn ($id) => (string) $id)->flip();
    $pending = $question->filter(fn ($q) => !isset($answeredIds[(string) $q->id]))->count();
@endphp
@section('page-subtitle', $pending . ' درخواست در انتظار پاسخ')

@section('content')

<div class="card">
    @if ($question->isEmpty())
        <div class="empty"><i class="fa-solid fa-chart-line"></i>هنوز درخواست تحلیلی ثبت نشده است.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>کاربر</th><th>نوع کسب و کار</th><th>شماره تماس</th><th>تاریخ ثبت</th><th>وضعیت</th><th>عملیات</th></tr>
                </thead>
                <tbody>
                    @foreach ($question->sortByDesc('created_at') as $item)
                        <tr>
                            <td class="nowrap"><strong>{{ $item->user_name }}</strong></td>
                            <td>{{ $item->business_type }}</td>
                            <td class="nowrap"><a href="tel:{{ $item->phone }}" class="ltr">{{ $item->phone }}</a></td>
                            <td class="nowrap">{{ $item->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($item->created_at)->format('Y/m/d') : '—' }}</td>
                            <td>
                                @if (isset($answeredIds[(string) $item->id]))
                                    <span class="badge badge-success">پاسخ داده شده</span>
                                @else
                                    <span class="badge badge-warning">در انتظار پاسخ</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('answerToClient', ['id' => $item->id]) }}" class="btn btn-secondary btn-sm"><i class="fa-solid fa-reply"></i> مشاهده و پاسخ</a>
                                    @include('AdminViews.partials.delete-button', ['action' => route('DeleteAnswersToClient', ['id' => $item->id]), 'confirm' => 'از حذف این درخواست مطمئن هستید؟', 'label' => ''])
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
