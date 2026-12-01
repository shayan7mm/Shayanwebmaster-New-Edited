<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>مدیریت کامنت ها</title>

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
    max-width:1500px;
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
    border:none;
    color:#fff;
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

.comment-box{
    min-width:280px;
    max-width:400px;
    max-height:120px;
    overflow:auto;
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:12px;
    text-align:right;
    line-height:2;
}

.form-select{
    border-radius:10px;
}

.status-btn{
    background:#111827;
    color:#fff;
    border:none;
    padding:10px 15px;
    border-radius:10px;
}

.delete-btn{
    background:#dc2626;
    color:#fff;
    text-decoration:none;
    padding:10px 15px;
    border-radius:10px;
    display:inline-block;
}

.delete-btn:hover,
.status-btn:hover{
    color:#fff;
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

    .comment-card{
        background:#fff;
        border-radius:18px;
        padding:20px;
        margin-bottom:15px;
        box-shadow:0 10px 25px rgba(0,0,0,.06);
    }

    .comment-card h5{
        margin-bottom:15px;
        font-weight:bold;
    }

    .comment-item{
        margin-bottom:10px;
        color:#555;
        line-height:2;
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
            مدیریت کامنت ها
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
                    <th>تاریخ</th>
                    <th>شناسه پست</th>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>متن کامنت</th>
                    <th>وضعیت</th>
                    <th>ثبت تغییر</th>
                    <th>پاسخ به</th>
                    <th>حذف</th>
                </tr>

            </thead>

            <tbody>

            @foreach ($comments as $item)

            <tr>

                <td>
                    {{ $item->created_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($item->created_at))->format('Y/m/d') : 'منتشر نشده' }}
                </td>

                <td>{{ $item->blog_post_id }}</td>

                <td>{{ $item->name }}</td>

                <td>{{ $item->email }}</td>

                <td>

                    <div class="comment-box">

                        {{ $item->content }}

                    </div>

                </td>

                <td>

                    <form action="{{ route('approvedComment') }}" method="POST">

                        @csrf

                        <input type="hidden"
                               name="comment_id"
                               value="{{ $item->id }}">

                        <select name="is_approved"
                                class="form-select">

                            <option value="0"
                            {{ $item->is_approved === null ? 'selected' : '' }}>
                                در انتظار بررسی
                            </option>

                            <option value="1"
                            {{ $item->is_approved === 1 ? 'selected' : '' }}>
                                تایید شده
                            </option>

                            <option value="0"
                            {{ $item->is_approved === 0 ? 'selected' : '' }}>
                                رد شده
                            </option>

                        </select>

                </td>

                <td>

                        <button type="submit"
                                class="status-btn">

                            ذخیره

                        </button>

                    </form>

                </td>

                <td>{{ $item->parent_id }}</td>

                <td>

                    <a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">

                        حذف

                    </a><form method="POST" action="{{ route('DeleteComment',['id'=>$item->id]) }}" style="display:none">@csrf</form>

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    <!-- موبایل -->

    <div class="mobile-cards">

        @foreach ($comments as $item)

        <div class="comment-card">

            <h5>{{ $item->name }}</h5>

            <div class="comment-item">
                <strong>پست:</strong>
                {{ $item->blog_post_id }}
            </div>

            <div class="comment-item">
                <strong>ایمیل:</strong>
                {{ $item->email }}
            </div>

            <div class="comment-item">
                <strong>تاریخ:</strong>
                {{ $item->created_at ? \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($item->created_at))->format('Y/m/d') : 'منتشر نشده' }}
            </div>

            <div class="comment-item">
                <strong>متن:</strong>
                <br>
                {{ $item->content }}
            </div>

            <div style="margin-top:15px;">

                <a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">

                    حذف کامنت

                </a><form method="POST" action="{{ route('DeleteComment',['id'=>$item->id]) }}" style="display:none">@csrf</form>

            </div>

        </div>

        @endforeach

    </div>

</div>

</body>

</html>