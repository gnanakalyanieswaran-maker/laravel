<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= , initial-scale=1.0">
    <title>show data</title>
</head>
<body>
    <table border="1" cell padding="10">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>age</th>
            <th>number</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        @foreach ($data as $row )
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->name }}</td>
            <td>{{ $row->age }}</td>
            <td>{{ $row->tel }}</td>
            <td>
                <img src="{{ asset('images/'.$row->img) }}" width="100">
            </td>
            <td>
                <!-- <a href="{{ url ('/edit/'.$row->id) }}">Edit</a> or-->
                <a href="/edit/{{ $row->id }}">Edit</a>
            </td>
            <td>
                <a href="/delete/{{ $row->id }}">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>