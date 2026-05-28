<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/store" method="post" enctype="multipart/form-data">
        @csrf
        <label for="name">name</label><br>
        <input type="text" name="name" id="name"><br><br>
        <label for="age">age</label><br>
        <input type="int" name="age" id="age"><br><br>
        <label for="tel">number</label><br>
        <input type="tel" name="tel" id="tel"><br><br>
        <label for="img">image</label>
        <input type="file" name="img" id="">
        <input type="submit">
    </form>
    
</body>
</html>