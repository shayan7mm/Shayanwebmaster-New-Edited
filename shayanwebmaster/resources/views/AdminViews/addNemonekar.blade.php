<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>افزودن نمونه کار</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}"/>

    <!-- Jodit Editor CSS -->
    <link rel="stylesheet" href="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.css" />
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h1 class="mb-4">ویرایش اطلاعات شخصی</h1>
                <a class="btn btn-primary mb-4" href="{{ route('admin') }}">بازگشت به صفحه اصلی</a>

                <form action="{{ route('insertNemonekar') }}" enctype="multipart/form-data" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">عنوان</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">خدمت</label>

                        <select name="service_id" class="form-control">

                            <option value="">
                                انتخاب خدمت
                            </option>

                            @foreach($services as $service)

                                <option value="{{ $service->id }}">
                                    {{ $service->title }}
                                </option>

                            @endforeach

                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">تصویر</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="describtion" class="form-label">توضیحات</label>
                        <textarea name="describtion" class="form-control" id="editor" placeholder="توضیحات ..." rows="3"></textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <!-- Jodit Editor JS -->
    <script src="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.js"></script>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Initialize Jodit Editor -->
    <script>
        const editor = Jodit.make("#editor", {
            uploader: {
                insertImageAsBase64URI: true
            }
        });
    </script>
</body>
</html>