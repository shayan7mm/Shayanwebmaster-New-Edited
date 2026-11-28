<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>اضافه کردن آلبوم جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">اضافه کردن آلبوم جدید</h1>

        <div class="d-flex justify-content-center mt-4">
            <a class="btn btn-primary mx-2" href="{{ route('admin') }}">بازگشت به پنل ادمین</a>
            <a class="btn btn-primary mx-2" href="{{ route('nemonekar') }}">بازگشت به پنل نمونه کارها</a>
        </div>

        <form class="mt-5" action="{{ route('insertMultyImage') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="alt_image" class="form-label">Alt for picture</label>
                <input type="text" class="form-control" id="alt_image" name="alt_image">
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">اضافه کردن تصویر نمونه کار</label>
                <input type="file" class="form-control" id="image" name="image">
            </div>
            <div class="mb-3">
                <label for="nemonekar_id" class="form-label">انتخاب دسته بندی</label>
                <select class="form-select" id="nemonekar_id" name="nemonekar_id">
                    <option selected>انتخاب دسته بندی</option>
                    @foreach ($nemonekars as $nemonekar)
                        <option value="{{ $nemonekar->id }}">{{ $nemonekar->title }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success">تکمیل و اضافه کردن</button>
        </form>
    </div>
</body>
</html>