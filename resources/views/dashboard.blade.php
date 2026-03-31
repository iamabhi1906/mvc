<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="h-dvh flex items-center justify-center flex-col gap-2 bg-gray-800 text-white">
    {{ $appName }}
    <p class="items-center flex justify-center text-2xl">Welcome to the dashboard</p>
    <p>{{ session('email') }}</p>
    <p>{{ session('message') }}</p>
</body>

</html>