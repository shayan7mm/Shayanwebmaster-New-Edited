<!DOCTYPE html>
<html dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>مدیریت خدمات</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
}

.service-img{
    width:100px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
}

.card{
    border:none;
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>مدیریت خدمات</h2>

        <div>

            <a href="{{ route('admin') }}"
               class="btn btn-secondary">
                بازگشت
            </a>

            <a href="{{ route('addService') }}"
               class="btn btn-success">
                افزودن خدمت
            </a>

        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>تصویر</th>
                        <th>عنوان</th>
                        <th>اسلاگ</th>
                        <th>عملیات</th>
                    </tr>

                </thead>

                <tbody>

                @foreach($services as $service)

                    <tr>

                        <td>

                            <img
                            src="{{ asset('img/'.$service->image) }}"
                            class="service-img">

                        </td>

                        <td>

                            {{ $service->title }}

                        </td>

                        <td>

                            {{ $service->slug }}

                        </td>

                        <td>

                            <a
                            href="{{ route('editService',$service->id) }}"
                            class="btn btn-primary btn-sm">

                                ویرایش

                            </a>

                            <a href="#" class="btn btn-danger btn-sm" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">

                                حذف

                            </a><form method="POST" action="{{ route('deleteService',$service->id) }}" style="display:none">@csrf</form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>