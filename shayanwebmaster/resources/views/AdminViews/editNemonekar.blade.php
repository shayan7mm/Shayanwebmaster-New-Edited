<!DOCTYPE html>
<html dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>edit-nemonekar</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&amp;display=swap" rel="stylesheet">

  <!-- Custom Stylesheets -->
  <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">

  <!-- Jodit CSS -->
  <link rel="stylesheet" href="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.css">

</head>
<body>
  <div class="container mt-5">
    <div class="card">
        <div class="card-body">
          
            <a class="btn btn-primary mb-4" href="{{ route('nemonekar') }}">بازگشت به صفحه نمونه کارها</a>

            <form action="{{ route('updateNemonekar') }}" enctype="multipart/form-data" method="POST" class="row g-3">
              @csrf
              <input type="hidden" name="id" value="{{ $nemonekars->id }}">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">عنوان</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $nemonekars->title }}">
                </div>
                <select
                    name="service_id"
                    class="form-control">

                    @foreach($services as $service)

                    <option
                    value="{{ $service->id }}"
                    {{ $nemonekars->service_id == $service->id ? 'selected' : '' }}>

                    {{ $service->title }}

                    </option>

                    @endforeach

                    </select>
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">تصویر</label>
                    <input type="file" class="form-control" id="image" name="image" value="{{ $nemonekars->image }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label for="describtion" class="form-label">توضیحات</label>
                    <textarea name="describtion" class="form-control" id="editor" rows="3">{!! $nemonekars->describtion !!}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">ذخیره</button>
                </div>
            </form>
        </div>
    </div>
</div>

  <!-- Bootstrap JS bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

  <!-- Jodit JS -->
  <script src="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.js"></script>

  <!-- JQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <!-- Custom Script for Jodit initialization -->
  <script>
    const editor = Jodit.make("#editor", {
        uploader: {
            insertImageAsBase64URI: true
        }
    });
</script>
</body>
</html>