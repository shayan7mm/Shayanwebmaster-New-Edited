<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>پیام های ارتباط با ما</title>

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

.message-box{
    min-width:280px;
    max-width:450px;
    max-height:120px;
    overflow:auto;
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:12px;
    text-align:right;
    line-height:2;
}

.delete-btn{
    background:#dc2626;
    color:#fff;
    text-decoration:none;
    padding:10px 15px;
    border-radius:10px;
    display:inline-block;
}

.delete-btn:hover{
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

    .contact-card{
        background:#fff;
        border-radius:18px;
        padding:20px;
        margin-bottom:15px;
        box-shadow:0 10px 25px rgba(0,0,0,.06);
    }

    .contact-card h5{
        margin-bottom:15px;
        font-weight:bold;
        color:#111827;
    }

    .contact-item{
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

```
<div class="top-bar">

    <h1 class="page-title">
        پیام های ارتباط با ما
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
                <th>شناسه</th>
                <th>نام</th>
                <th>شماره تماس</th>
                <th>موضوع</th>
                <th>متن پیام</th>
                <th>حذف</th>
            </tr>

        </thead>

        <tbody>

        @foreach ($contactUs as $contact)

        <tr>

            <td>{{ $contact->id }}</td>

            <td>{{ $contact->name }}</td>

            <td>{{ $contact->PhoneNumber }}</td>

            <td>{{ $contact->subject }}</td>

            <td>

                <div class="message-box">

                    {{ $contact->message }}

                </div>

            </td>

            <td>

                <a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این پیام مطمئن هستید؟')) this.nextElementSibling.submit();">

                    حذف

                </a><form method="POST" action="{{ route('deleteContact',['id'=>$contact->id]) }}" style="display:none">@csrf</form>

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

<!-- موبایل -->

<div class="mobile-cards">

    @foreach ($contactUs as $contact)

    <div class="contact-card">

        <h5>{{ $contact->name }}</h5>

        <div class="contact-item">
            <strong>شناسه:</strong>
            {{ $contact->id }}
        </div>

        <div class="contact-item">
            <strong>شماره تماس:</strong>
            {{ $contact->PhoneNumber }}
        </div>

        <div class="contact-item">
            <strong>موضوع:</strong>
            {{ $contact->subject }}
        </div>

        <div class="contact-item">
            <strong>پیام:</strong>
            <br>
            {{ $contact->message }}
        </div>

        <div style="margin-top:15px;">

            <a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">

                حذف پیام

            </a><form method="POST" action="{{ route('deleteContact',['id'=>$contact->id]) }}" style="display:none">@csrf</form>

        </div>

    </div>

    @endforeach

</div>
```

</div>

</body>

</html>
