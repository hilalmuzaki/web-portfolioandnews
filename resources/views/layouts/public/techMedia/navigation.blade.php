<nav>
    <div class="w-full text-u_light bg-u_primary py-2.5 fixed top-0">
        <div class="flex justify-between px-4 sm:px-20 lg:px-4 lg:justify-center items-center space-x-4">
            <a href="{{ route('techMedia.home') }}"><img src="{{ asset('img/iconwebsite1.png') }}" alt="icon-hilalmuzaki"
                    class="w-6 rounded-full border border-u_third"></a>
            <div class="hidden lg:flex items-center space-x-4 text-sm font-light">
                <x-navlinkcenter href="{{ route('techMedia.home') }}" :active="request()->routeIs('techMedia.home')">Home</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('techMedia.trends') }}" :active="request()->routeIs('techMedia.trends')">Trends</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('techMedia.latest') }}" :active="request()->routeIs('techMedia.latest')">Latest</x-navlinkcenter>
                <div class="relative group">
                    <x-navlinkcenter href="{{ route('techMedia.topicsMain') }}" :active="request()->routeIs('techMedia.topicsMain')">Topics
                        <x-heroicon-s-chevron-down class="ml-2 size-3.5" /></x-navlinkcenter>
                    <div
                        class="absolute flex flex-col pt-4 w-52 justify-center bg-u_primary rounded-b-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <x-subNavTA href="{{ route('techMedia.topicsAI') }}" :active="request()->routeIs('techMedia.topicsAI')">Artificial
                            Intelligence</x-subNavTA>
                        <x-subNavTA href="{{ route('techMedia.topicsCyberSecurity') }}" :active="request()->routeIs('techMedia.topicsCyberSecurity')">Cyber
                            Security</x-subNavTA>
                        <x-subNavTA href="{{ route('techMedia.topicsGadget') }}" :active="request()->routeIs('techMedia.topicsGadget')">Gadget</x-subNavTA>
                        <x-subNavTA href="{{ route('techMedia.topicsSoftwareDev') }}" :active="request()->routeIs('techMedia.topicsSoftwareDev')">Software
                            Development</x-subNavTA>
                    </div>
                </div>
                <x-navlinkcenter href="{{ route('techMedia.about') }}" :active="request()->routeIs('techMedia.about')">About</x-navlinkcenter>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('techMedia.search') }}"><x-uni-search-o
                        class="size-6 px-1 py-1 rounded-full fill-u_light bg-u_third hover:bg-u_secondary transition-transform duration-200 hover:scale-110" /></a>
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
                <x-navlinkcenter href="{{ route('techMedia.home') }}" :active="request()->routeIs('techMedia.home')">Home</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('techMedia.trends') }}" :active="request()->routeIs('techMedia.trends')">Trends</x-navlinkcenter>
                <x-navlinkcenter href="{{ route('techMedia.latest') }}" :active="request()->routeIs('techMedia.latest')">Latest</x-navlinkcenter>
                <div x-data="{ open: false }" class="lg:relative group">
                    <div class="block lg:hidden">
                        <button type="button" @click="open = !open"
                            class="flex w-full items-center px-4 sm:px-2.5 py-2.5 lg:py-1 font-normal active:bg-u_third hover:bg-u_third sm:rounded-lg lg:rounded-xl cursor-pointer">
                            Topics
                            <x-heroicon-s-chevron-down class="ml-2 size-3.5" />
                        </button>
                        <div x-show="open" x-transition class="flex flex-col w-full rounded-b-xl">
                            <x-subNavTA href="{{ route('techMedia.topicsMain') }}" :active="request()->routeIs('techMedia.topicsMain')">
                                All Topics</x-subNavTA>
                            <x-subNavTA href="{{ route('techMedia.topicsAI') }}" :active="request()->routeIs('techMedia.topicsAI')">Artificial
                                Intelligence</x-subNavTA>
                            <x-subNavTA href="{{ route('techMedia.topicsCyberSecurity') }}" :active="request()->routeIs('techMedia.topicsCyberSecurity')">Cyber
                                Security</x-subNavTA>
                            <x-subNavTA href="{{ route('techMedia.topicsGadget') }}"
                                :active="request()->routeIs('techMedia.topicsGadget')">Gadget</x-subNavTA>
                            <x-subNavTA href="{{ route('techMedia.topicsSoftwareDev') }}" :active="request()->routeIs('techMedia.topicsSoftwareDev')">Software
                                Development</x-subNavTA>
                        </div>
                    </div>
                </div>
                <x-navlinkcenter href="{{ route('techMedia.about') }}" :active="request()->routeIs('techMedia.about')">About</x-navlinkcenter>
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
