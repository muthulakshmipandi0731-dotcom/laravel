<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <b><a href="/create">Add Employee</a></b>
    <h1>EMPLOYEE</h1>
    <table border="1" cellpading="10">
        <tr>
        <th>id</th>
        <th>name</th>
        <th>email</th>
        <th>Phone</th>
        <th>Images</th>
        <th>Edit or Delete</th>
    </tr>
    @foreach($data as $row)
    <tr>
        <td>{{$row->id}}</td>
        <td>{{$row->name}}</td>
        <td>{{$row->email}}</td>
        <td>{{$row->tell}}</td>
        <td>
            <img src="{{asset('images/'.$row->img)}}" width="100" alt="">
        </td>
        <td><a href="{{ url('/edit/'.$row->id)}}">Edit</a>
        <a href="{{ url('/delete/'.$row->id)}}">Delete</a>
       </td>
    </tr>
    @endforeach
</table>
</body>
</html>