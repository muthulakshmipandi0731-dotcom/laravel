<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{url('/edit/'.$data->id)}}" method="post">
        @csrf
     <input type="text" name="name" value="{{$data->name}}">
     <br><br>
     <input type="email" name="email" value="{{$data->email}}">
     <br><br>
      <input type="tel" name="tell" value="{{$data->tell}}">
     <br><br> 
     <input type="file" value="img" >
      <input type="submit" value="Update">
</form>

     
   

    

</body>
</html>