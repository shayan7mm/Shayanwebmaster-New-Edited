<!DOCTYPE html>

<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>پنل مدیریت</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#7c3aed;
    --primary-light:#8b5cf6;
    --dark:#111827;
    --dark-2:#1f2937;
    --border:#e5e7eb;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f5f7fb;
    font-family:tahoma;
}

/* Sidebar */

.sidebar{
    width:280px;
    height:100vh;
    position:fixed;
    right:0;
    top:0;
    overflow-y:auto;

    background:
    linear-gradient(
    180deg,
    #111827 0%,
    #1f2937 100%
    );

    padding:25px 15px;

    z-index:999;
}

.logo-box{
    text-align:center;
    margin-bottom:25px;
}

.logo-box h3{
    color:#fff;
    font-size:24px;
    margin:0;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;

    text-decoration:none;

    color:#d1d5db;

    padding:14px 16px;

    border-radius:14px;

    margin-bottom:8px;

    transition:.25s;
}

.sidebar a:hover{
    background:rgba(124,58,237,.15);
    color:#fff;
    transform:translateX(-4px);
}

.sidebar a.active{
    background:linear-gradient(
    135deg,
    var(--primary),
    var(--primary-light)
    );

    color:#fff;
}

.sidebar hr{
    border-color:rgba(255,255,255,.1);
}

/* Content */

.content{
    margin-right:280px;
    padding:30px;
}

.topbar{
    background:rgba(255,255,255,.85);

    backdrop-filter:blur(10px);

    border-radius:20px;

    padding:20px 25px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-bottom:25px;

    box-shadow:
    0 10px 30px rgba(0,0,0,.05);
}

.topbar h2{
    margin:0;
    font-size:28px;
    font-weight:700;
}

/* Cards */

.info-card{
    background:#fff;

    border-radius:24px;

    padding:30px;

    height:100%;

    box-shadow:
    0 15px 35px rgba(0,0,0,.06);

    transition:.3s;
}

.info-card:hover{
    transform:translateY(-5px);

    box-shadow:
    0 20px 45px rgba(124,58,237,.12);
}

.info-title{
    font-size:22px;
    font-weight:700;

    margin-bottom:20px;

    color:#111827;
}

.info-item{
    background:#f8fafc;

    border-radius:14px;

    padding:14px 16px;

    margin-bottom:12px;
}

.info-item strong{
    color:#7c3aed;
}

.btn-purple{
    background:linear-gradient(
    135deg,
    var(--primary),
    var(--primary-light)
    );

    color:#fff;
    border:none;

    border-radius:14px;

    padding:12px 22px;
}

.btn-purple:hover{
    color:#fff;
    opacity:.95;
}

.btn-danger-custom{
    border-radius:14px;
}

/* Mobile */

.mobile-toggle{
    display:none;
}

@media(max-width:992px){

    .sidebar{
        transform:translateX(100%);
        transition:.3s;
    }

    .sidebar.show{
        transform:translateX(0);
    }

    .content{
        margin-right:0;
        padding:15px;
    }

    .mobile-toggle{
        display:inline-block;
    }

    .topbar{
        padding:15px;
    }

    .topbar h2{
        font-size:20px;
    }

}

</style>

</head>
<body>

<div class="sidebar" id="sidebar">

```
<div class="logo-box">
    <h3>⚡ پنل مدیریت</h3>
</div>

<a class="active" href="{{ route('admin') }}">
    🏠 داشبورد
</a>

<a href="{{ route('services') }}">
    🧩 خدمات
</a>

<a href="{{ route('nemonekar') }}">
    📁 نمونه کارها
</a>

<a href="{{ route('multyImage') }}">
    📸 افزودن آلبوم
</a>

<a href="{{ route('DeleteMultyImage') }}">
    🖼 آلبوم تصاویر
</a>

<a href="{{ route('adminBlogs') }}">
    ✍️ نوشتن وبلاگ
</a>

<a href="{{ route('blogs') }}">
    📚 همه وبلاگ‌ها
</a>

<a href="{{ route('orders') }}">
    🛒 سفارشات
</a>

<a href="{{ route('contactUs') }}">
    💬 پیام کاربران
</a>

<a href="{{ route('adminAnswers') }}">
    📊 تحلیل سایت‌ها
</a>

<a href="{{ route('allcomments') }}">
    💭 کامنت‌ها
</a>

<hr>

<a href="{{ route('user') }}">
    👤 پنل کاربری
</a>

<a href="{{ route('logout') }}">
    🚪 خروج
</a>
```

</div>

<div class="content">

```
<div class="topbar">

    <button
    class="btn btn-dark mobile-toggle"
    onclick="toggleSidebar()">

        ☰

    </button>

    <h2>
        🚀 داشبورد مدیریت
    </h2>

</div>

<div class="row g-4">

    @foreach ($options as $option)

    <div class="col-lg-6">

        <div class="info-card">

            <div class="info-title">
                اطلاعات سایت
            </div>

            <div class="info-item">
                <strong>📍 آدرس:</strong>
                {{ $option->address }}
            </div>

            <div class="info-item">
                <strong>📞 تلفن:</strong>
                {{ $option->phone }}
            </div>

            <div class="info-item">
                <strong>✉️ ایمیل:</strong>
                {{ $option->email }}
            </div>

            <br>

            <a
            href="{{ route('editOptions',['id'=>$option->id]) }}"
            class="btn btn-purple">

                ✏️ ویرایش اطلاعات

            </a>

        </div>

    </div>

    @endforeach

</div>
```

</div>

<script>

function toggleSidebar(){

document
.getElementById('sidebar')
.classList.toggle('show');

}

</script>

</body>
</html>
