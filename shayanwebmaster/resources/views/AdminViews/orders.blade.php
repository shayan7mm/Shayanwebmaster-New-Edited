<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>مدیریت سفارشات</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

:root{
    --primary:#7c3aed;
    --primary2:#8b5cf6;
}

body{
    background:#f5f7fb;
    font-family:tahoma;
}

.page-wrapper{
    max-width:1400px;
    margin:auto;
    padding:40px 20px;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:25px;
}

.page-title{
    font-size:30px;
    font-weight:700;
    color:#111827;
}

.btn-purple{
    background:linear-gradient(
    135deg,
    var(--primary),
    var(--primary2)
    );
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:12px;
    text-decoration:none;
}

.btn-purple:hover{
    color:#fff;
}

.table-card{
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.06);
}

.table{
    margin:0;
    vertical-align:middle;
}

.table thead{
    background:#111827;
    color:#fff;
}

.table th,
.table td{
    padding:16px;
    text-align:center;
}

.check{
    color:#16a34a;
    font-weight:bold;
    font-size:18px;
}

.cross{
    color:#dc2626;
    font-weight:bold;
    font-size:18px;
}

.delete-btn{
    background:#dc2626;
    color:#fff;
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
}

.delete-btn:hover{
    color:#fff;
}

.description-box{
    max-width:250px;
    max-height:90px;
    overflow:auto;
    line-height:1.9;
}

.mobile-cards{
    display:none;
}

@media(max-width:992px){

    .table-card{
        display:none;
    }

    .mobile-cards{
        display:block;
    }

    .order-card{
        background:#fff;
        border-radius:18px;
        padding:20px;
        margin-bottom:15px;
        box-shadow:0 10px 25px rgba(0,0,0,.06);
    }

    .order-card h5{
        margin-bottom:15px;
        font-weight:bold;
    }

    .order-item{
        margin-bottom:10px;
        color:#555;
    }

    .page-title{
        font-size:24px;
    }

}

</style>

</head>

<body>

<div class="page-wrapper">

    <div class="top-bar">

        <h1 class="page-title">
            مدیریت سفارشات
        </h1>

        <a href="{{ route('admin') }}"
           class="btn-purple">

            بازگشت به پنل

        </a>

    </div>

    <!-- دسکتاپ -->

    <div class="table-card">

        <table class="table">

            <thead>

                <tr>
                    <th>توضیحات</th>
                    <th>همه</th>
                    <th>اینستا</th>
                    <th>سئو</th>
                    <th>گرافیک</th>
                    <th>وردپرس</th>
                    <th>کدنویسی</th>
                    <th>لوگو</th>
                    <th>کد معرف</th>
                    <th>نام معرف</th>
                    <th>شماره</th>
                    <th>عملیات</th>
                </tr>

            </thead>

            <tbody>

            @foreach ($sefaresh as $item)

                <tr>

                    <td>
                        <div class="description-box">
                            {{ $item->describtion }}
                        </div>
                    </td>

                    <td><span class="check">✓</span></td>
                    <td><span class="check">✓</span></td>
                    <td><span class="cross">✕</span></td>
                    <td><span class="check">✓</span></td>
                    <td><span class="check">✓</span></td>
                    <td><span class="cross">✕</span></td>
                    <td><span class="check">✓</span></td>

                    <td>{{ $item->presentor_code }}</td>

                    <td>

                    @foreach ($second as $seconds)

                        @if ($seconds->code == $item->presentor_code)

                            @foreach ($user as $users)

                                @if ($seconds->user_id == $users->id)

                                    {{ $users->name }}

                                @endif

                            @endforeach

                        @endif

                    @endforeach

                    </td>

                    <td>{{ $item->phone }}</td>

                    <td>

                        <a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">

                            حذف

                        </a><form method="POST" action="{{ route('deleteSefaresh',['id'=>$item->id]) }}" style="display:none">@csrf</form>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    <!-- موبایل -->

    <div class="mobile-cards">

        @foreach ($sefaresh as $item)

        <div class="order-card">

            <h5>
                سفارش جدید
            </h5>

            <div class="order-item">
                <strong>شماره:</strong>
                {{ $item->phone }}
            </div>

            <div class="order-item">
                <strong>کد معرف:</strong>
                {{ $item->presentor_code }}
            </div>

            <div class="order-item">
                <strong>توضیحات:</strong>
                {{ $item->describtion }}
            </div>

            <a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">

                حذف سفارش

            </a><form method="POST" action="{{ route('deleteSefaresh',['id'=>$item->id]) }}" style="display:none">@csrf</form>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>