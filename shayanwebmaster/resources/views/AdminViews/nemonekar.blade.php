<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>مدیریت نمونه کارها</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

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
    margin-bottom:30px;
}

.page-title{
    font-size:32px;
    font-weight:700;
    color:#111827;
    margin:0;
}

.action-buttons{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn-purple{
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    color:#fff;
    border:none;
    border-radius:14px;
    padding:12px 20px;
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

.table th{
    border:none;
    padding:18px;
}

.table td{
    padding:18px;
}

.portfolio-image{
    width:120px;
    height:80px;
    border-radius:12px;
    object-fit:cover;
}

.description-box{
    max-width:450px;
    max-height:90px;
    overflow:auto;
    line-height:1.9;
    color:#555;
}

.action-btn{
    border:none;
    padding:10px 16px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    color:#fff;
    font-size:14px;
}

.edit-btn{
    background:#111827;
}

.delete-btn{
    background:#dc2626;
}

.edit-btn:hover,
.delete-btn:hover{
    color:#fff;
}

@media(max-width:992px){

    .table-card{
        overflow-x:auto;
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
        مدیریت نمونه کارها
    </h1>

    <div class="action-buttons">

        <a
        href="{{ route('admin') }}"
        class="btn btn-outline-dark">

            بازگشت به پنل

        </a>

        <a
        href="{{ route('addNemonekar') }}"
        class="btn btn-purple">

            افزودن نمونه کار

        </a>

    </div>

</div>

<div class="table-card">

    <table class="table">

        <thead>

            <tr>

                <th>شناسه</th>

                <th>عنوان</th>

                <th>تصویر</th>

                <th>توضیحات</th>

                <th>ویرایش</th>

                <th>حذف</th>

            </tr>

        </thead>

        <tbody>

            @foreach ($nemonekars as $nemonekar)

            <tr>

                <td>

                    {{ $nemonekar->id }}

                </td>

                <td>

                    {!! $nemonekar->title !!}

                </td>

                <td>

                    <img
                    src="{{ asset('img/'.$nemonekar->image) }}"
                    class="portfolio-image"
                    alt="{{ $nemonekar->title }}">

                </td>

                <td>

                    <div class="description-box">

                        {!! $nemonekar->describtion !!}

                    </div>

                </td>

                <td>

                    <a
                    href="{{ route('editNemonekar',['id'=>$nemonekar->id]) }}"
                    class="action-btn edit-btn">

                        ویرایش

                    </a>

                </td>

                <td>

                    <a href="#" class="action-btn delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این نمونه کار مطمئن هستید؟')) this.nextElementSibling.submit();">

                        حذف

                    </a><form method="POST" action="{{ route('deleteNemonekar',['id'=>$nemonekar->id]) }}" style="display:none">@csrf</form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>


</div>

</body>
</html>
