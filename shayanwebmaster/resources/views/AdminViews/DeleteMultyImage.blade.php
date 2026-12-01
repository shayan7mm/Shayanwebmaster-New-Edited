<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>nemonekar pannel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
    <h1>hello from nemonekar</h1>
    <div class="center">
        <a class="btn btn-primary" href="{{ route('admin') }}">بازگشت به صفحه اصلی</a>
    </div>
    <br>
    
    <div class="">
        <table class="table">
          <thead>
            <tr>
              <th scope="col">id</th>
             
             
              <th scope="col">image</th>
             
              <th scope="col"> delete</th>
            </tr>
          </thead>
          <tbody> 
           @foreach ($multyImages as $multy)
           <tr>
           <td>{{ $multy->id }} </td>
             
              <td><img src="{{ asset('img/'.$multy->image) }}" width="100px" height="100px" ></td>
             
             <td><a href="#" class="btn btn-dark" onclick="event.preventDefault(); if (confirm('از حذف این مورد مطمئن هستید؟')) this.nextElementSibling.submit();">delete</a><form method="POST" action="{{ route('deleteMulty', ['id' => $multy->id]) }}" style="display:none">@csrf</form></td>
            
            </tr>
           @endforeach  
            </div>   
          </tbody>
        </table>
</body>
</html>