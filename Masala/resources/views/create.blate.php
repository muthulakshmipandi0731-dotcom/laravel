<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2 class="logo">LOGIN</h2>
   <form action="/store" method="post">
    @csrf
        <input type="email" name="email" id="email">
        <input type="passward" name="passward" id="passward">
        <input type="submit" value="submit">
    </form>
</body>
</html>