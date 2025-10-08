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
</head>

<body class="min-h-screen bg-u_dark_1 text-u_light">
    <main class="flex-grow">
        <section class="standard-layout-internal-section-1">
            <div
                class="fixed min-w-[70%] max-w-[90%] sm:min-w-[50%] sm:max-w-[70%] lg:min-w-[40%] lg:max-w-[60%] inset-0 place-content-center place-self-center justify-center items-center p-4 lg:p-7 bg-u_red_2 space-y-5 rounded-2xl lg:rounded-3xl shadow-xl shadow-u_third">
                @yield('content')
            </div>
        </section>
    </main>

    @yield('script')
</body>

</html>
