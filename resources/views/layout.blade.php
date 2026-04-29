<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-dvh flex flex-col justify-between">
    @include('header')
    <div class="flex-1 h-full">
        @yield('basic.layout')
    </div>
    @include('footer')
</body>

</html>