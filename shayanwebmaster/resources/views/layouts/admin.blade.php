<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'داشبورد') | پنل مدیریت شایان وب مستر</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon1.png') }}">

    {{-- فقط فایل‌های محلی؛ هیچ CDN خارجی که لود صفحه را معطل کند --}}
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}">
    @stack('styles')
</head>
<body class="admin">
@php
    $nav = [
        ['route' => 'admin', 'icon' => 'fa-gauge-high', 'label' => 'داشبورد', 'active' => ['admin', 'editOptions']],
        ['route' => 'services', 'icon' => 'fa-layer-group', 'label' => 'خدمات', 'active' => ['services', 'addService', 'editService']],
        ['route' => 'nemonekar', 'icon' => 'fa-briefcase', 'label' => 'نمونه کارها', 'active' => ['nemonekar', 'addNemonekar', 'editNemonekar']],
        ['route' => 'multyImage', 'icon' => 'fa-plus', 'label' => 'افزودن به آلبوم', 'active' => ['multyImage']],
        ['route' => 'DeleteMultyImage', 'icon' => 'fa-images', 'label' => 'آلبوم تصاویر', 'active' => ['DeleteMultyImage']],
        ['route' => 'adminBlogs', 'icon' => 'fa-pen-to-square', 'label' => 'نوشتن مقاله', 'active' => ['adminBlogs']],
        ['route' => 'blogs', 'icon' => 'fa-newspaper', 'label' => 'همه مقالات', 'active' => ['blogs', 'editBlog', 'blog.show']],
        ['route' => 'allcomments', 'icon' => 'fa-comments', 'label' => 'کامنت‌ها', 'active' => ['allcomments']],
        ['route' => 'orders', 'icon' => 'fa-cart-shopping', 'label' => 'سفارشات', 'active' => ['orders']],
        ['route' => 'contactUs', 'icon' => 'fa-envelope-open-text', 'label' => 'پیام‌های کاربران', 'active' => ['contactUs']],
        ['route' => 'adminAnswers', 'icon' => 'fa-chart-line', 'label' => 'تحلیل کسب و کار', 'active' => ['adminAnswers', 'answerToClient']],
        ['route' => 'users', 'icon' => 'fa-users', 'label' => 'کاربران', 'active' => ['users']],
    ];
@endphp

<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin') }}" class="brand">
        <img src="{{ asset('img/favicon.png') }}" alt="" width="40" height="40">
        <span>Shayan <b>WebMaster</b></span>
    </a>

    <nav class="nav">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}" @class(['nav-link', 'active' => request()->routeIs(...$item['active'])])>
                <i class="fa-solid {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="nav nav-bottom">
        <a href="{{ route('user') }}" class="nav-link" target="_blank" rel="noopener">
            <i class="fa-solid fa-house"></i><span>مشاهده سایت</span>
        </a>
        <a href="{{ route('logout') }}" class="nav-link nav-danger">
            <i class="fa-solid fa-arrow-right-from-bracket"></i><span>خروج</span>
        </a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="main">
    <header class="topbar">
        <button type="button" class="icon-btn menu-btn" id="menuBtn" aria-label="باز کردن منو">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="topbar-title">
            <h1>@yield('page-title', 'داشبورد')</h1>
            @hasSection('page-subtitle')
                <p>@yield('page-subtitle')</p>
            @endif
        </div>
        <div class="topbar-actions">@yield('actions')</div>
    </header>

    <main class="content">
        @if (session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if (session('alert'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('alert')['message'] ?? '' }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="{{ asset('assets/admin/admin.js') }}" defer></script>
@stack('scripts')
</body>
</html>
