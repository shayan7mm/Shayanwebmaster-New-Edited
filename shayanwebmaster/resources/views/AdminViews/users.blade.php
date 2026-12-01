<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فرم ثبت نام</title>
    <link href="https://fonts.googleapis.com/css2?family=Lalezar&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Lalezar', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #005bac;
            color: white;
        }
        table td {
            background-color: #f9f9f9;
        }
        .delete-btn {
            background-color: #005bac;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .delete-btn:hover {
            background-color: #003d7a;
        }
        @media (max-width: 768px) {
            table th, table td {
                padding: 10px;
                font-size: 14px;
            }
            .delete-btn {
                padding: 5px 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a class="delete-btn" href="{{ route('admin') }}">بازگشت</a>
        <h2 style="text-align: center; margin: 20px 0;">لیست افرادی که در سایت ثبت نام کرده اند</h2>
        <table>
            <thead>
                <tr>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>تاریخ ثبت نام</th>
                    <th>حذف کاربر</th>
                    <th>کد اختصاصی</th>
                    
                   
                </tr>
            </thead>
            <tbody>
                @foreach ($user as $users)
                <tr>
                    <td>{{ $users->name }}</td>
                    <td>{{ $users->email }}</td>
                    <td>{{ \Morilog\Jalali\Jalalian::fromCarbon($users->created_at)->format('Y/m/d H:i') }}</td>
                    <td><a href="#" class="delete-btn" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">حذف کاربر</a><form method="POST" action="{{ route('deleteUser', ['id' => $users->id]) }}" style="display:none">@csrf</form></td>
                    @foreach ($second as $item)
                        @if ($users->id == $item->user_id)
                            <td>{{ $item->code }}</td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
                
            </tbody>
        </table>
    </div>
</body>
</html>