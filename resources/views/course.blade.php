<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-dvh flex flex-col items-center justify-center">
    <p>Welcome to my:- {{ $appName }}</p>
    <h1 class="h-full flex items-center justify-center text-3xl font-semibold">Course:- {{ $course ? $course : "No Course Found" }}</h1>
</body>

</html>