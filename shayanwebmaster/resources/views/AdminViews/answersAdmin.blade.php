<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لیست تحلیل کاربران</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f7fb;
    font-family:tahoma;
    min-height:100vh;
    padding:30px 15px;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    gap:15px;
    flex-wrap:wrap;
}

.page-title{
    font-size:30px;
    font-weight:700;
    color:#1f2937;
}

.back-btn{
    background:#111827;
    color:#fff;
    text-decoration:none;
    padding:12px 22px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.back-btn:hover{
    background:#000;
    color:#fff;
}

.main-card{
    background:#fff;
    border-radius:24px;
    padding:25px;
    box-shadow:0 15px 50px rgba(0,0,0,.08);
}

.table-responsive{
    border-radius:18px;
    overflow:hidden;
}

table{
    margin-bottom:0 !important;
}

thead th{
    background:#111827 !important;
    color:#fff !important;
    border:none !important;
    padding:18px !important;
    white-space:nowrap;
    text-align:center;
}

tbody td{
    vertical-align:middle;
    text-align:center;
    padding:16px !important;
}

tbody tr{
    transition:.3s;
}

tbody tr:hover{
    background:#f8fafc;
}

.btn-action{
    border:none;
    text-decoration:none;
    padding:10px 16px;
    border-radius:10px;
    color:#fff;
    font-size:14px;
    font-weight:600;
    display:inline-block;
}

.btn-delete{
    background:#dc2626;
}

.btn-delete:hover{
    background:#b91c1c;
    color:#fff;
}

.btn-reply{
    background:#2563eb;
}

.btn-reply:hover{
    background:#1d4ed8;
    color:#fff;
}

.status-success{
    background:#dcfce7;
    color:#166534;
    padding:8px 14px;
    border-radius:10px;
    font-size:13px;
    font-weight:700;
    display:inline-block;
}

.status-pending{
    background:#fef3c7;
    color:#92400e;
    padding:8px 14px;
    border-radius:10px;
    font-size:13px;
    font-weight:700;
    display:inline-block;
}

.mobile-card{
    display:none;
}

@media(max-width:992px){

    .table-responsive{
        display:none;
    }

    .mobile-card{
        display:block;
    }

    .analysis-card{
        background:#fff;
        border-radius:20px;
        padding:18px;
        margin-bottom:18px;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
    }

    .analysis-item{
        margin-bottom:10px;
        font-size:14px;
        color:#374151;
    }

    .analysis-item strong{
        color:#111827;
    }

    .card-actions{
        display:flex;
        gap:10px;
        margin-top:15px;
    }

    .card-actions a{
        flex:1;
        text-align:center;
    }

    .page-title{
        font-size:24px;
    }

}

</style>
</head>

<body>

<div class="container-fluid" style="max-width:1400px;">

    <div class="page-header">
        <h1 class="page-title">مدیریت تحلیل کاربران</h1>

        <a href="{{ route('admin') }}" class="back-btn">
            بازگشت به پنل
        </a>
    </div>

    <div class="main-card">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>شناسه کاربر</th>
                        <th>نام کاربر</th>
                        <th>شماره تماس</th>
                        <th>تاریخ ثبت</th>
                        <th>وضعیت</th>
                        <th>پاسخ</th>
                        <th>حذف</th>
                    </tr>
                </thead>

                <tbody>

                @foreach ($question as $item)

                    @php
                        $answered = false;

                        foreach($answers as $answer){
                            if($item->id == $answer->question_id){
                                $answered = true;
                                break;
                            }
                        }
                    @endphp

                    <tr>

                        <td>{{ $item->user_id }}</td>

                        <td>{{ $item->user_name }}</td>

                        <td>{{ $item->phone }}</td>

                        <td>{{ $item->created_at }}</td>

                        <td>
                            @if($answered)
                                <span class="status-success">
                                    تکمیل شده
                                </span>
                            @else
                                <span class="status-pending">
                                    در انتظار پاسخ
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('answerToClient',['id'=>$item->id]) }}"
                               class="btn-action btn-reply">
                                مشاهده و پاسخ
                            </a>
                        </td>

                        <td>
                            <a href="#" class="btn-action btn-delete" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">
                                حذف
                            </a><form method="POST" action="{{ route('DeleteAnswersToClient',['id'=>$item->id]) }}" style="display:none">@csrf</form>
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

        <div class="mobile-card">

            @foreach ($question as $item)

                @php
                    $answered = false;

                    foreach($answers as $answer){
                        if($item->id == $answer->question_id){
                            $answered = true;
                            break;
                        }
                    }
                @endphp

                <div class="analysis-card">

                    <div class="analysis-item">
                        <strong>شناسه کاربر :</strong>
                        {{ $item->user_id }}
                    </div>

                    <div class="analysis-item">
                        <strong>نام کاربر :</strong>
                        {{ $item->user_name }}
                    </div>

                    <div class="analysis-item">
                        <strong>شماره تماس :</strong>
                        {{ $item->phone }}
                    </div>

                    <div class="analysis-item">
                        <strong>تاریخ ثبت :</strong>
                        {{ $item->created_at }}
                    </div>

                    <div class="analysis-item">
                        <strong>وضعیت :</strong>

                        @if($answered)
                            <span class="status-success">
                                تکمیل شده
                            </span>
                        @else
                            <span class="status-pending">
                                در انتظار پاسخ
                            </span>
                        @endif
                    </div>

                    <div class="card-actions">

                        <a href="{{ route('answerToClient',['id'=>$item->id]) }}"
                           class="btn-action btn-reply">
                            پاسخ
                        </a>

                        <a href="#" class="btn-action btn-delete" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">
                            حذف
                        </a><form method="POST" action="{{ route('DeleteAnswersToClient',['id'=>$item->id]) }}" style="display:none">@csrf</form>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

</body>
</html>