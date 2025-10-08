<!DOCTYPE html>
<html lang="en" class="h-screen">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('img/iconwebsite1.png') }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <script src="app.js"></script>
</head>

<body class="bg-u_dark_2 text-u_light">
    <main class="px-4 lg:px-16 py-16 sm:py-5 w-full flex justify-between">@yield('content')</main>
</body>

</html>
