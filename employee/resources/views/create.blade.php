<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/store" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="name">name</label>
        <input type="text" name="name" id="name"><br><br>
        <label for="email">email</label>
        <input type="email" name="email" id="email"><br><br>
        <label for="tell">phone</label>
        <input type="tel" name="tell" id="tell"><br><br>
        <input type="file" name="img" id="">
        <input type="submit" value="submit">
    </form>
</body>
</html>