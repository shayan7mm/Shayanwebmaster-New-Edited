<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit-options</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


    
</head>
<body>
    <div class="center">
    <h1>ویرایش اطلاعات شخصی</h1>
    </div>
    <div class="center">
        <a class="btn btn-primary" href="{{ route('admin') }}">بازگشت به صفحه اصلی</a>
    </div>
    
    <form class="upSpace" action="{{ route('updateOptions') }}" enctype="multipart/form-data" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $options->id }}">
        <div class="form-group">
           
          <label for="profileImage">profileImage 1</label>
       
          <input type="file" class="form-control" id="" name="profileImage" value="{{ $options->profileImage }}">    
        
            <label for="profileImage">profileImage 2 </label>
       
            <input type="file" class="form-control" id="" name="secondImage" value="{{ $options->secondImage }}">

            <label for="email"> email </label>
       
            <input type="text" class="form-control" id="email" name="email" value="{{ $options->email }}">
             
          <label for="textarea"> address</label>
  <textarea class="form-control" id="exampleFormControlTextarea1" rows="9" name="address" >{{ $options->address }}</textarea>
        <div class="form-group">
           
            <label for="CategoryName"> phone </label>
       
            <input type="text" class="form-control" id="" name="phone" value="{{ $options->phone }}">
           
          </div>
        </div>  
        <button type="submit" class="btn btn-default">تکمیل تغییرات و ذخیره کردن</button>
    
    </form>
    
</body>
</html>