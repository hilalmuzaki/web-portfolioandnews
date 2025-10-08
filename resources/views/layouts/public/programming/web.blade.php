<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('img/iconwebsite1.png') }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
</head>

<body class="flex flex-col min-h-screen bg-u_dark_1 text-u_light">
    <header class="w-full" style="z-index: 99999999;">
        @include('layouts.public.programming.navigation')
    </header>

    <div class="fixed bottom-[5%] right-[5%] lg:bottom-[8%] lg:right-[4%]" style="z-index: 999;">
        <button type="button" id="contactButton"
            class="flex p-2.5 bg-u_third hover:bg-u_secondary shadow-md shadow-u_dark_1 text-u_light rounded-full transition-transform duration-200 hover:scale-110">
            <x-bi-chat-text class="size-8 sm:size-12 lg:size-8" />
        </button>
    </div>

    <div class="hidden fixed inset-0 w-fit place-content-center place-self-center items-center transition-all duration-300 ease-in-out"
        style="z-index: 9999;" id="contact">
        <div
            class="bg-u_dark_1 shadow-lg shadow-u_third rounded-xl w-full grid-cols-1 items-center p-4 sm:p-9 space-y-7">
            <div class="w-full flex justify-between items-center space-x-5">
                <h1 class="standard-title-1">Contact Me</h1>
                <button type="button" id="contactClose" aria-controls="createAdminNav" aria-expanded="false"><x-bi-x-lg
                        class="size-4 hover:fill-u_third" /></button>
            </div>
            <div class="w-full grid grid-cols-4 gap-5">
                <a href="https://wa.me/6289612812239?text=Hi%20Hilal" target="_blank"
                    rel="noopener noreferrer"><x-bi-whatsapp class="standard-icon-link-logo-1" /></a>
                <a href="mailto:hilalmwork@gmail.com" target="_blank" rel="noopener noreferrer"><x-bi-envelope
                        class="standard-icon-link-logo-1" /></a>
                <a href="https://discord.com/users/1238403525403349022" target="_blank"
                    rel="noopener noreferrer"><x-bi-discord class="standard-icon-link-logo-1" /></a>
                <a href="https://t.me/hilalmuzaki" target="_blank" rel="noopener noreferrer"><x-bi-telegram
                        class="standard-icon-link-logo-1" /></a>
            </div>
        </div>
    </div>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="">
        @include('layouts.public.programming.footer')
    </footer>

    @stack('script')

    <script>
        const contactButton = document.getElementById("contactButton");
        const contactClose = document.getElementById("contactClose");
        const contact = document.getElementById("contact");

        contactButton.addEventListener("click", function() {
            contact.classList.toggle("hidden");

            const isExpanded =
                contactButton.getAttribute("aria-expanded") === "true";
            contactButton.setAttribute("aria-expanded", !isExpanded);
        });

        contactClose.addEventListener("click", function() {
            contact.classList.add("hidden");

            const isExpanded =
                contactClose.getAttribute("aria-expanded") === "true";
            contactClose.setAttribute("aria-expanded", !isExpanded);
        });

        document.addEventListener("click", function(e) {
            if (!contact.contains(e.target) && !contactButton.contains(e.target)) {
                contact.classList.add("hidden");
                contactButton.setAttribute("aria-expanded", "false");
            }
        });
    </script>
</body>

</html>
