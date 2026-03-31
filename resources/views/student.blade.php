<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h1>Student Dashboard</h1>
    @if ($student)
        <p>{{ $student['name'] }}</p>
    @else
        <p>No Student Found</p>
    @endif
</body>

</html>