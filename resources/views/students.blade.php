<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h1>Student Dashboard</h1>
    <table>
        @foreach ($students as $student)
        <tr>
            @foreach ($student as $data)
            <td>{{ $data }}</td>
            @endforeach
        </tr>
        @endforeach
    </table>
</body>

</html>