<!DOCTYPE html>
<html lang="en" class="h-screen">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('img/iconwebsite1.png') }}">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/dateRange.css'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="{{ asset('vendor/smart-ads/js/banner-manager.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @yield('style')
    @livewireStyles
</head>

<body class="flex flex-col min-h-screen bg-u_dark_1 text-u_light">
    <header style="z-index: 99999999;">
        @include('layouts.operator.navigation')
    </header>

    <main class="flex-grow sm:pl-[25%] lg:pl-[20%]">
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('a[href*="#"]');
            const sections = document.querySelectorAll('.content-section');

            const observerOptions = {
                root: null, // viewport
                rootMargin: '-50% 0px -50% 0px',
                threshold: 0
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const sectionId = entry.target.id;

                        navLinks.forEach(link => {
                            link.classList.remove('bg-u_third');
                        });

                        const activeLink = document.querySelector(`a[href$="#${sectionId}"]`);

                        if (activeLink) {
                            activeLink.classList.add('bg-u_third');
                        }
                    }
                });
            }, observerOptions);

            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>

    @yield('script')
    @livewireScripts
</body>

</html>
