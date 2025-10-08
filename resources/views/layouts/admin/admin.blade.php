<!DOCTYPE html>
<html lang="en" class="h-screen">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('img/iconwebsite1.png') }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/trix.css') }}">
</head>

<body class="flex flex-col min-h-screen bg-u_dark_1 text-u_light">
    <header style="z-index: 99999999;">
        @include('layouts.admin.navigation')
    </header>

    <main class="flex-grow sm:pl-[25%] lg:pl-[20%]">
        @yield('content')
    </main>

    @yield('script')
</body>

</html>
