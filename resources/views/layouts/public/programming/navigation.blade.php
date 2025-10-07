<nav>
    <div class="w-full text-u_light bg-u_primary py-2.5 fixed top-0">
        <div class="flex justify-between px-4 sm:px-20 lg:px-4 lg:justify-center items-center space-x-4">
            <a href="{{ route('programming.home') }}"><img src="{{ asset('img/iconwebsite1.png') }}" alt="icon-hilalmuzaki"
                    class="w-6 rounded-full border border-u_third"></a>
            <div class="hidden lg:flex items-center space-x-4 text-sm font-light">
                <x-navlinkcenter href="{{ route('programming.home') }}" :active="request()->routeIs('programming.home')">Home</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('programming.portfolio') }}"
                    :active="request()->routeIs('programming.portfolio')">Portfolio</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('programming.service') }}" :active="request()->routeIs('programming.service')">Service</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('techMedia.home') }}" :active="request()->routeIs('techMedia.home')">Media</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('programming.home') . '#about' }}">About</x-navlinkcenter>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('programming.search') }}"><x-uni-search-o
                        class="size-6 px-1 py-1 rounded-full fill-u_light bg-u_third hover:bg-u_secondary lg:transition-transform lg:duration-200 lg:hover:scale-110" /></a>
                <div class="lg:hidden flex items-center">
                    <button class="items-center hover:text-u_third" type="button" id="hamburgerbutton"
                        aria-controls="menumobile" aria-expanded="false">
                        <x-heroicon-c-bars-2 class="block size-6" id="hamburgericon" />
                        <x-heroicon-o-x-mark class="hidden size-6" id="closeicon" />
                    </button>
                </div>
            </div>
        </div>

        <div id="menumobile" class="lg:hidden hidden transition-all duration-300 ease-in-out">
            <div class="absolute flex flex-col sm:px-20 w-full top-11 bg-u_primary text-lg">
                <x-navlinkcenter href="{{ route('programming.home') }}" :active="request()->routeIs('programming.home')">Home</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('programming.portfolio') }}"
                    :active="request()->routeIs('programming.portfolio')">Portfolio</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('programming.service') }}" :active="request()->routeIs('programming.service')">Service</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('techMedia.home') }}" :active="request()->routeIs('techMedia.home')">Media</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('programming.home') . '#about' }}">About</x-navlinkcenter>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const hamburgerButton = document.getElementById("hamburgerbutton");
        const menuMobile = document.getElementById("menumobile");
        const hamburgerIcon = document.getElementById("hamburgericon");
        const closeIcon = document.getElementById("closeicon");

        if (!hamburgerButton || !menuMobile || !hamburgerIcon || !closeIcon) return;

        hamburgerButton.addEventListener("click", function() {
            menuMobile.classList.toggle("hidden");
            hamburgerIcon.classList.toggle("hidden");
            closeIcon.classList.toggle("hidden");

            const isExpanded = hamburgerButton.getAttribute("aria-expanded") === "true";
            hamburgerButton.setAttribute("aria-expanded", !isExpanded);
        });

        document.addEventListener("click", function(e) {
            const isMenuOpen = !menuMobile.classList.contains("hidden");
            const clickInsideMenu = menuMobile.contains(e.target);
            const clickOnButton = hamburgerButton.contains(e.target);

            if (isMenuOpen && !clickInsideMenu && !clickOnButton) {
                menuMobile.classList.add("hidden");
                hamburgerIcon.classList.remove("hidden");
                closeIcon.classList.add("hidden");
                hamburgerButton.setAttribute("aria-expanded", "false");
            }
        });
    });
</script>
