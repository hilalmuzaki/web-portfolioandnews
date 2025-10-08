<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('img/iconwebsite1.png') }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
</head>

<body class="flex flex-col min-h-screen bg-u_dark_1 text-u_light">
    <header style="z-index: 99999999;">
        @include('layouts.public.programming.navsearch')
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="">
        @include('layouts.public.programming.footer')
    </footer>

    @stack('script')
</body>

</html>
