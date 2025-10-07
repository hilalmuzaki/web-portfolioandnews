<!DOCTYPE html>
<html lang="en" class="h-screen">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('img/iconwebsite1.png') }}">
    <title>Internal - Hilal Muzaki</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/trix.css') }}">
</head>

<body class="min-h-screen bg-u_dark_2 text-u_light">
    <section class="standard-layout-internal-section-1">
        <div class="fixed w-[60%] lg:w-[40%] inset-0 place-content-center place-self-center justify-center items-center p-4 lg:p-7 bg-u_dark_1 space-y-5 rounded-2xl lg:rounded-3xl shadow-xl shadow-u_third">
            <H1 class="standard-title-page-admin-1 text-center">Let&apos;s work!</H1>
            <div class="space-y-2.5">
                <a href="{{ route('admin.home') }}" class="button-text-full-scale-110-1">Admin</a>
                <a href="{{ route('operator.home') }}" class="button-text-full-scale-110-1">Operator</a>
                <a href="{{ route('headOperator.home') }}" class="button-text-full-scale-110-1">Head Operator</a>
            </div>
        </div>
    </section>
</body>

</html>
