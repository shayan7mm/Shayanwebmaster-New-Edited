@extends('layouts.admin')

@section('title', 'کامنت‌ها')
@section('page-title', 'مدیریت کامنت‌ها')
@section('page-subtitle', $comments->where('is_approved', 0)->count() . ' کامنت در انتظار تایید')

@section('content')
@php $postTitles = $blog->pluck('title', 'id'); @endphp

<div class="card">
    @if ($comments->isEmpty())
        <div class="empty"><i class="fa-solid fa-comments"></i>هنوز کامنتی ثبت نشده است.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>نویسنده</th><th>متن</th><th>مقاله</th><th>تاریخ</th><th>وضعیت</th><th>حذف</th></tr>
                </thead>
                <tbody>
                    @foreach ($comments->sortByDesc('created_at') as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->name }}</strong>
                                <div class="muted ltr" style="font-size: 12px;">{{ $item->email }}</div>
                            </td>
                            <td>
                                @if ($item->parent_id)
                                    <span class="badge badge-muted" style="margin-bottom: 4px;">پاسخ به #{{ $item->parent_id }}</span>
                                @endif
                                <div class="cell-clamp" title="{{ $item->content }}">{{ $item->content }}</div>
                            </td>
                            <td>{{ $postTitles[$item->blog_post_id] ?? '—' }}</td>
                            <td class="nowrap">{{ $item->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($item->created_at)->format('Y/m/d') : '—' }}</td>
                            <td>
                                <form action="{{ route('approvedComment') }}" method="POST" class="actions" style="flex-wrap: nowrap;">
                                    @csrf
                                    <input type="hidden" name="comment_id" value="{{ $item->id }}">
                                    <select name="is_approved" class="select" style="min-width: 130px; padding-top: 7px; padding-bottom: 7px;">
                                        <option value="0" @selected(!$item->is_approved)>تایید نشده</option>
                                        <option value="1" @selected($item->is_approved)>تایید شده</option>
                                    </select>
                                    <button type="submit" class="btn btn-secondary btn-sm"><i class="fa-solid fa-check"></i></button>
                                </form>
                            </td>
                            <td>
                                @include('AdminViews.partials.delete-button', ['action' => route('DeleteComment', ['id' => $item->id]), 'confirm' => 'از حذف این کامنت مطمئن هستید؟', 'label' => ''])
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
