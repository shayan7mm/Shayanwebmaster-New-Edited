<!DOCTYPE html>

<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>بررسی تحلیل کسب و کار</title>

<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Vazirmatn',sans-serif;
    background:#f4f7fb;
    direction:rtl;
    color:#1e293b;
}

.container{
    max-width:1200px;
    margin:auto;
    padding:40px 15px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.header-title{
    background:linear-gradient(135deg,#1e293b,#334155);
    color:#fff;
    padding:18px 24px;
    border-radius:18px;
    font-size:22px;
    font-weight:700;
}

.back-btn{
    text-decoration:none;
    background:#2563eb;
    color:#fff;
    padding:12px 22px;
    border-radius:12px;
    font-weight:600;
    transition:.2s;
}

.back-btn:hover{
    background:#1d4ed8;
    color:#fff;
}

.card-box{
    background:#fff;
    border-radius:24px;
    padding:30px;
    box-shadow:0 15px 50px rgba(15,23,42,.08);
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#f8fafc;
    color:#334155;
    padding:16px;
    border-bottom:1px solid #e5e7eb;
    width:220px;
    font-weight:700;
}

td{
    padding:16px;
    border-bottom:1px solid #eef2f7;
}

tr:last-child td,
tr:last-child th{
    border-bottom:none;
}

select{
    width:100%;
    border:1px solid #dbe2ea;
    border-radius:12px;
    padding:12px;
    font-family:'Vazirmatn',sans-serif;
    background:#fff;
}

.description-box{
    background:#f8fafc;
    padding:18px;
    border-radius:14px;
    line-height:2;
}

.answer-box{
    margin-top:30px;
    background:#fff;
    border-radius:24px;
    padding:30px;
    box-shadow:0 15px 50px rgba(15,23,42,.08);
}

.answer-title{
    font-size:22px;
    font-weight:800;
    margin-bottom:20px;
}

textarea{
    width:100%;
    min-height:220px;
    border:1px solid #dbe2ea;
    border-radius:18px;
    padding:18px;
    resize:vertical;
    font-family:'Vazirmatn',sans-serif;
    outline:none;
}

textarea:focus{
    border-color:#2563eb;
}

.submit-btn{
    border:none;
    background:#16a34a;
    color:#fff;
    padding:14px 30px;
    border-radius:14px;
    font-family:'Vazirmatn',sans-serif;
    font-weight:700;
    margin-top:15px;
    cursor:pointer;
}

.submit-btn:hover{
    background:#15803d;
}

@media(max-width:768px){

    .header{
        flex-direction:column;
        align-items:stretch;
    }

    .header-title{
        text-align:center;
        font-size:18px;
    }

    .back-btn{
        text-align:center;
    }

    .card-box,
    .answer-box{
        padding:18px;
    }

    table{
        min-width:700px;
    }

}

</style>

</head>

<body>

<div class="container">

```
<div class="header">

    <div class="header-title">
        نوع کسب و کار : {{$question->business_type}}
    </div>

    <a href="{{ route('adminAnswers') }}" class="back-btn">
        بازگشت
    </a>

</div>

<div class="card-box">

    <div class="table-wrapper">

        <table>

            <tr>
                <th>اینستاگرام</th>
                <td>
                    <select disabled>
                        <option value="5" {{ $question->instagram == 5 ? 'selected' : '' }}>فقط پیج دارم ولی درآمدی ازش ندارم</option>
                        <option value="0" {{ $question->instagram == 0 ? 'selected' : '' }}>فعال نیستم</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>سئو</th>
                <td>
                    <select disabled>
                        <option value="10" {{ $question->seo == 20 ? 'selected' : '' }}>دائما روی رشد و سئوی سایتم کار میکنم</option>
                        <option value="5" {{ $question->seo == 5 ? 'selected' : '' }}>سایت دارم ولی از سئو اطلاعی ندارم</option>
                        <option value="0" {{ $question->seo == 0 ? 'selected' : '' }}>اصلا سایتی ندارم</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>کوچینگ</th>
                <td>
                    <select disabled>
                        <option value="5" {{ $question->coaching == 5 ? 'selected' : '' }}>کوچ دائم دارم و مشاوره میگیرم</option>
                        <option value="5" {{ $question->coaching == 5 ? 'selected' : '' }}>در صورت نیاز مشاوره میگیرم</option>
                        <option value="0" {{ $question->coaching == 0 ? 'selected' : '' }}>هیچ وقت مشاوره نگرفته ام</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>فروش حرفه‌ای</th>
                <td>
                    <select disabled>
                        <option value="10" {{ $question->professional_sales == 10 ? 'selected' : '' }}>دوره های فروش حرفه ای دیده ام</option>
                        <option value="5" {{ $question->professional_sales == 5 ? 'selected' : '' }}>فروش بصورت سنتی را بلدم</option>
                        <option value="0" {{ $question->professional_sales == 0 ? 'selected' : '' }}>اطلاعات خاصی درباره فروش ندارم</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>لوگو</th>
                <td>
                    <select disabled>
                        <option value="10" {{ $question->logo == 10 ? 'selected' : '' }}>لوگوی اختصاصی دارم</option>
                        <option value="5" {{ $question->logo == 5 ? 'selected' : '' }}>از لوگوی آماده استفاده می کنم</option>
                        <option value="0" {{ $question->logo == 0 ? 'selected' : '' }}>لوگو ندارم</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>تبلیغات فیزیکی</th>
                <td>
                    <select disabled>
                        <option value="15" {{ $question->phisical_ad == 15 ? 'selected' : '' }}>دائما تبلیغات میکنم</option>
                        <option value="10" {{ $question->phisical_ad == 10 ? 'selected' : '' }}>فقط گاهی تبلیغات میکنم</option>
                        <option value="0" {{ $question->phisical_ad == 0 ? 'selected' : '' }}>تا حالا تبلیغی انجام ندادم</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>تبلیغات مجازی</th>
                <td>
                    <select disabled>
                        <option value="10" {{ $question->virtual_ad == 10 ? 'selected' : '' }}>دائما در فضای مجازی تبلیغ میکنم</option>
                        <option value="5" {{ $question->virtual_ad == 5 ? 'selected' : '' }}>فقط گاهی تبلیغ میکنم</option>
                        <option value="0" {{ $question->virtual_ad == 0 ? 'selected' : '' }}>اصلا تبلیغ نمیکنم</option>
                    </select>
                </td>
            </tr>

            <tr>
                <th>توضیحات</th>
                <td>
                    <div class="description-box">
                        {{ $question->decribtion }}
                    </div>
                </td>
            </tr>

        </table>

    </div>

</div>

<div class="answer-box">

    <div class="answer-title">
        ثبت پاسخ تحلیل
    </div>

    <form action="{{ route('insertAnswer') }}" method="POST">

        @csrf

        <textarea
            name="answer"
            placeholder="پاسخ خود را برای کاربر وارد کنید..."
        ></textarea>

        <input
            type="hidden"
            name="question_id"
            value="{{ $question->id }}"
        >

        <button type="submit" class="submit-btn">
            ثبت پاسخ
        </button>

    </form>

</div>
```

</div>

</body>
</html>
