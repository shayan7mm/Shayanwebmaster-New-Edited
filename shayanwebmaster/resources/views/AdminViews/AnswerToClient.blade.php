@extends('layouts.admin')

@section('title', 'پاسخ به تحلیل')
@section('page-title', 'تحلیل کسب و کار ' . $question->user_name)
@section('page-subtitle', 'نوع کسب و کار: ' . $question->business_type)

@section('actions')
    <a href="{{ route('adminAnswers') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-right"></i> بازگشت</a>
@endsection

@section('content')
@php
    // برچسب گزینه‌ها همان متن فرم پرسشنامه است (CustomersViews/QuestionCustomer)
    $fields = [
        'website' => ['وبسایت', [20 => 'بله، وبسایت دارم', 0 => 'وبسایت ندارم']],
        'seo' => ['سئو', [10 => 'دائما روی رشد و سئوی سایتم کار می‌کنم', 5 => 'سایت دارم ولی از سئو اطلاعی ندارم', 0 => 'اصلا سایتی ندارم']],
        'logo' => ['لوگو', [10 => 'لوگوی اختصاصی دارم', 5 => 'از لوگوی آماده استفاده می‌کنم', 0 => 'لوگو ندارم']],
        'instagram' => ['اینستاگرام', [20 => 'فعالم و پیج حرفه‌ای و کاملی دارم', 10 => 'فعالم ولی حرفه‌ای و مستمر نیست', 5 => 'فقط پیج دارم ولی درآمدی ازش ندارم', 0 => 'فعال نیستم']],
        'phisical_ad' => ['تبلیغات فیزیکی', [15 => 'دائما تبلیغات می‌کنم', 10 => 'فقط گاهی تبلیغات می‌کنم', 0 => 'تا حالا تبلیغی انجام ندادم']],
        'virtual_ad' => ['تبلیغات مجازی', [10 => 'دائما در فضای مجازی تبلیغ می‌کنم', 5 => 'فقط گاهی تبلیغ می‌کنم', 0 => 'اصلا تبلیغ نمی‌کنم']],
        'professional_sales' => ['فروش حرفه‌ای', [10 => 'دوره‌های فروش حرفه‌ای دیده‌ام', 5 => 'فروش به صورت سنتی را بلدم', 0 => 'اطلاعات خاصی درباره فروش ندارم']],
        'coaching' => ['کوچینگ و مشاوره', [5 => 'مشاوره می‌گیرم (دائم یا در صورت نیاز)', 0 => 'هیچ وقت مشاوره نگرفته‌ام']],
    ];
    $score = collect(array_keys($fields))->sum(fn ($f) => (int) $question->$f);
    $maxScore = collect($fields)->sum(fn ($f) => max(array_keys($f[1])));
@endphp

<div class="grid grid-3">
    <div class="card span-2">
        <div class="card-header">
            <h2>پاسخ‌های پرسشنامه</h2>
            <span class="badge badge-muted">امتیاز: {{ $score }} از {{ $maxScore }}</span>
        </div>
        <div class="card-body">
            <dl class="info-list">
                @foreach ($fields as $field => [$label, $options])
                    <div class="info-row">
                        <dt>{{ $label }}</dt>
                        <dd>{{ $options[(int) $question->$field] ?? ($question->$field ?? '—') }}</dd>
                    </div>
                @endforeach
                <div class="info-row">
                    <dt>توضیحات کاربر</dt>
                    <dd>{{ $question->decribtion ?: '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="grid" style="align-content: start;">
        <div class="card">
            <div class="card-header"><h2>اطلاعات تماس</h2></div>
            <div class="card-body">
                <dl class="info-list">
                    <div class="info-row"><dt>نام</dt><dd>{{ $question->user_name }}</dd></div>
                    <div class="info-row"><dt>تلفن</dt><dd><a href="tel:{{ $question->phone }}" class="ltr">{{ $question->phone }}</a></dd></div>
                    <div class="info-row"><dt>تاریخ ثبت</dt><dd>{{ $question->created_at ? \Morilog\Jalali\Jalalian::fromCarbon($question->created_at)->format('Y/m/d H:i') : '—' }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>ثبت پاسخ تحلیل</h2></div>
            <div class="card-body">
                <form action="{{ route('insertAnswer') }}" method="POST" class="form-grid">
                    @csrf
                    <input type="hidden" name="question_id" value="{{ $question->id }}">
                    <div class="field full">
                        <label for="answer">پاسخ برای کاربر</label>
                        <textarea id="answer" name="answer" class="textarea" rows="8" required placeholder="تحلیل و پیشنهادهای خود را بنویسید...">{{ old('answer') }}</textarea>
                    </div>
                    <div class="form-actions full">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> ثبت پاسخ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
