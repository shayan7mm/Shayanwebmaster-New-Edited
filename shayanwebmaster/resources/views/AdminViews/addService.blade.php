<!DOCTYPE html>
<html dir="rtl">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>افزودن خدمت</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.css"/>

</head>
<body>

<div class="container py-5">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="mb-4">
                افزودن خدمت جدید
            </h2>

            <a href="{{ route('services') }}"
               class="btn btn-secondary mb-4">

                بازگشت

            </a>

            <form
            action="{{ route('insertService') }}"
            method="POST"
            enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label>
                        عنوان خدمت
                    </label>

                    <input
                    type="text"
                    name="title"
                    class="form-control">

                </div>

                <div class="mb-3">

                    <label>
                        تصویر
                    </label>

                    <input
                    type="file"
                    name="image"
                    class="form-control">

                </div>

                <div class="mb-3">

                    <label>
                        توضیحات
                    </label>

                    <textarea
                    id="editor"
                    name="description"
                    class="form-control"></textarea>

                </div>

                <button
                class="btn btn-success">

                    ذخیره خدمت

                </button>

            </form>

        </div>

    </div>

</div>

<script src="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.js"></script>

<script>

Jodit.make('#editor');

</script>

</body>
</html>