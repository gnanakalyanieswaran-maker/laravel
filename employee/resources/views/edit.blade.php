<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <form action="/edit/{{ $data->id }}" method="POST">
    @csrf
    <input type="text" name="name" value="{{ $data->name }}">
    <br><br>
    <input type="int" name="age" value="{{ $data->age }}">
    <br><br>
    <input type="text" name="tel" value="{{ $data->tel }}">
    <br><br>
    <input type="file" name="img" value="{{ $data->img }}"><br><br>
    <input type="submit" value="update">
    </form>
</body>
</html>