<nav>
    <div class="fixed top-0 items-center">
        <div id="menuMobile"
            class="hidden transform transition-all duration-200 ease-in-out w-[65%] sm:w-[25%] lg:w-[20%] bg-u_dark_2 text-u_light px-4 pt-6 pb-12 fixed top-0 bottom-0 overflow-y-auto scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-400 z-50 sm:block">
            <div class="h-full flex flex-col space-y-7">
                <div class="flex justify-between space-x-2 items-center">
                    <a href="{{ route('admin.home') }}">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('img/iconwebsite1.png') }}" alt=""
                                class="size-6 rounded-full border border-u_third">
                            <H1 class="text-base sm:text-lg font-bold">Admin</H1>
                        </div>

                    </a>
                    <button type="button" id="closeButton" aria-controls="menuMobile" aria-expanded="false"
                        class="sm:hidden text-u_light hover:text-u_third">
                        <x-heroicon-o-x-mark class="size-5" />
                    </button>
                </div>
                <div class="space-y-2 sm:space-y-3">
                    <div class="space-y-5">
                        {{-- search --}}
                        <form action="{{ route('searchAdmin') }}" method="GET"
                            class="flex items-center px-3 py-2 gap-x-1 rounded-xl lg:rounded-2xl border border-u_third">
                            <label for="query">
                                <x-uni-search-o class="size-4" />
                            </label>
                            <input type="text" name="search" placeholder="Search here..."
                                class="form-control w-full rounded-xl text-sm bg-transparent placeholder-u_light/80 appearance-none ring-transparent border-transparent focus:ring-transparent focus:border-transparent"
                                value="{{ request('query') }}">
                        </form>
                        <div class="space-y-1">
                            {{-- create data --}}
                            <button type="button" id="createButtonAdminNav" aria-controls="createOperatorNav"
                                aria-expanded="false"
                                class="w-full flex text-sm p-1.5 gap-x-3 items-center rounded-lg sm:rounded-xl font-bold hover:bg-u_third">
                                <x-bi-plus-square-dotted class="size-4" />Create
                                Data
                            </button>
                        </div>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    <div class="space-y-1">
                        {{-- home --}}
                        <x-navlinkadmin href="{{ route('admin.home') }}" :active="request()->routeIs('admin.home')"><x-heroicon-s-home
                                class="size-4" />Home</x-navlinkadmin>

                        {{-- portfolio --}}
                        <button type="button"
                            class="w-full flex p-1.5 gap-x-3 rounded-lg sm:rounded-xl items-center text-sm font-bold hover:bg-u_third active:ring-0"
                            id="portfolio">
                            <div class="flex">
                                <x-bi-image class="size-4" />
                            </div>
                            <div class="w-full flex justify-between items-center">
                                Portfolio<x-heroicon-s-chevron-right class="size-3" id="arrowPortfolio" />
                            </div>
                        </button>
                        <div class="space-y-1 pl-[10%] hidden" id="subPortfolio">
                            <x-navlinkadmin href="{{ route('admin.portfolioMain') }}"
                                :active="request()->routeIs('admin.portfolioMain')">Main</x-navlinkadmin>
                            <x-navlinkadmin href="{{ route('pp.main') }}" :active="request()->routeIs('pp.main')">Programming</x-navlinkadmin>
                        </div>

                        {{-- article --}}
                        <button type="button"
                            class="w-full flex p-1.5 gap-x-3 rounded-lg sm:rounded-xl items-center text-sm font-bold hover:bg-u_third focus:border-u_third"
                            id="article">
                            <div class="flex">
                                <x-bi-layout-text-window-reverse class="size-4" />
                            </div>
                            <div class="w-full flex justify-between items-center">
                                Article<x-heroicon-s-chevron-right class="size-3" id="arrowArticle" />
                            </div>
                        </button>
                        <div class="space-y-1 pl-[10%] hidden" id="subArticle">
                            <x-navlinkadmin href="{{ route('admin.articleMain') }}"
                                :active="request()->routeIs('admin.articleMain')">Main</x-navlinkadmin>
                            <x-navlinkadmin href="{{ route('ta.main') }}" :active="request()->routeIs('ta.main')">Technology</x-navlinkadmin>
                        </div>

                        {{-- insights --}}
                        <button type="button"
                            class="w-full flex p-1.5 gap-x-3 rounded-lg sm:rounded-xl items-center text-sm font-bold hover:bg-u_third active:ring-0"
                            id="insights">
                            <div class="flex">
                                <x-bi-graph-up-arrow class="size-4" />
                            </div>
                            <div class="w-full flex justify-between items-center">
                                Insights<x-heroicon-s-chevron-right class="size-3" id="arrowInsights" />
                            </div>
                        </button>
                        <div class="space-y-1 pl-[10%] hidden" id="subInsights">
                            <x-navlinkadmin href="{{ route('admin.insightsMain') }}"
                                :active="request()->routeIs('admin.insightsMain')">Main</x-navlinkadmin>
                            <x-navlinkadmin href="{{ route('admin.insightsPP') }}"
                                :active="request()->routeIs('admin.insightsPP')">PP</x-navlinkadmin>
                            <x-navlinkadmin href="{{ route('admin.insightsTA') }}"
                                :active="request()->routeIs('admin.insightsTA')">TA</x-navlinkadmin>
                        </div>

                        {{-- public view --}}
                        <x-navlinkadmin href="{{ route('programming.home') }}" :active="request()->routeIs('programming.home')"><x-bi-people
                                class="size-4" />Public
                            View</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- profile --}}
                    <div class="pb-12">
                        <x-navlinkadmin href="{{ route('admin.profileSelf') }}" :active="request()->routeIs('admin.profileSelf')"><x-uni-user-o
                                class="size-4" />Profile</x-navlinkadmin>
                    </div>
                </div>
            </div>
        </div>
        <div class="sm:hidden flex absolute left-4 top-5">
            <button class="p-1.5 bg-u_third hover:bg-u_secondary text-u_light rounded-lg" type="button"
                id="hamburgerButton" aria-controls="menuMobile" aria-expanded="false">
                <x-heroicon-c-bars-2 class="size-5" />
            </button>
        </div>
    </div>
    <div class="hidden fixed inset-0 w-fit place-content-center place-self-center items-center transition-all duration-300 ease-in-out"
        id="createAdminNav">
        <div
            class="bg-u_dark_1 shadow-u_third shadow-xl grid-cols-1 items-center px-4 pt-4 pb-8 sm:px-9 sm:pt-9 sm:pb-16 space-y-5 rounded-2xl lg:rounded-3xl">
            <div class="w-full flex justify-between items-center space-x-5">
                <h1 class="standard-title-1">Post Content</h1>
                <button type="button" id="closeCreateButtonAdminNav" aria-controls="createAdminNav"
                    aria-expanded="false"><x-bi-x-lg class="size-4 hover:fill-u_third" /></button>
            </div>
            <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-5">
                {{-- programming portfolio --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">Programming Portfolio</span></h2>
                    @include('template.button.actionPostAdmin.createNavAdmin1', [
                        'create' => route('pp.create'),
                    ])
                </div>

                {{-- tech article --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">Tech Article</span></h2>
                    @include('template.button.actionPostAdmin.createNavAdmin1', [
                        'create' => route('ta.create'),
                    ])
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menu = document.getElementById('menuMobile');
        const openBtn = document.getElementById('hamburgerButton');
        const closeBtn = document.getElementById('closeButton');

        if (!menu || !openBtn || !closeBtn) return;

        function openMenu() {
            menu.classList.remove('hidden');
            setTimeout(() => {
                menu.classList.add('translate-x-0', 'opacity-100');
                menu.classList.remove('-translate-x-full', 'opacity-0');
            }, 10);
            openBtn.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            menu.classList.add('-translate-x-full', 'opacity-0');
            menu.classList.remove('translate-x-0', 'opacity-100');
            openBtn.setAttribute('aria-expanded', 'false');

            menu.addEventListener('transitionend', function handler() {
                menu.classList.add('hidden');
                menu.removeEventListener('transitionend', handler);
            });
        }

        openBtn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);

        document.addEventListener('click', function(e) {
            if (
                !menu.contains(e.target) &&
                !openBtn.contains(e.target) &&
                !menu.classList.contains('hidden')
            ) {
                closeMenu();
            }
        });


    });

    function dropdownPortfolio() {
        document.querySelector("#subPortfolio").classList.toggle("hidden");
        document.querySelector("#arrowPortfolio").classList.toggle("rotate-90");
        document.querySelector("#subArticle").classList.add("hidden");
        document.querySelector("#arrowArticle").classList.remove("rotate-90");
        document.querySelector("#subInsights").classList.add("hidden");
        document.querySelector("#arrowInsights").classList.remove("rotate-90");
    }

    function dropdownArticle() {
        document.querySelector("#subArticle").classList.toggle("hidden");
        document.querySelector("#arrowArticle").classList.toggle("rotate-90");
        document.querySelector("#subPortfolio").classList.add("hidden");
        document.querySelector("#arrowPortfolio").classList.remove("rotate-90");
        document.querySelector("#subInsights").classList.add("hidden");
        document.querySelector("#arrowInsights").classList.remove("rotate-90");
    }

    function dropdownInsights() {
        document.querySelector("#subInsights").classList.toggle("hidden");
        document.querySelector("#arrowInsights").classList.toggle("rotate-90");
        document.querySelector("#subPortfolio").classList.add("hidden");
        document.querySelector("#arrowPortfolio").classList.remove("rotate-90");
        document.querySelector("#subArticle").classList.add("hidden");
        document.querySelector("#arrowArticle").classList.remove("rotate-90");
    }

    const Portfolio = document.querySelector("#portfolio");
    const Article = document.querySelector("#article");
    const Insights = document.querySelector("#insights");

    Portfolio.addEventListener("click", dropdownPortfolio);
    Article.addEventListener("click", dropdownArticle);
    Insights.addEventListener("click", dropdownInsights);

    // create js
    const createButtonAdminNav = document.getElementById(
        "createButtonAdminNav"
    );
    const closeCreateButtonAdminNav = document.getElementById(
        "closeCreateButtonAdminNav"
    );
    const createAdminNav = document.getElementById("createAdminNav");

    createButtonAdminNav.addEventListener("click", function() {
        createAdminNav.classList.toggle("hidden");

        const isExpanded =
            createButtonAdminNav.getAttribute("aria-expanded") === "true";
        createButtonAdminNav.setAttribute("aria-expanded", !isExpanded);
    });

    closeCreateButtonAdminNav.addEventListener("click", function() {
        createAdminNav.classList.add("hidden");

        const isExpanded =
            closeCreateButtonAdminNav.getAttribute("aria-expanded") === "true";
        closeCreateButtonAdminNav.setAttribute("aria-expanded", !isExpanded);
    });

    document.addEventListener("click", function(e) {
        if (!createAdminNav.contains(e.target) && !createButtonAdminNav.contains(e.target)) {
            createAdminNav.classList.add("hidden");
            createButtonAdminNav.setAttribute("aria-expanded", "false");
        }
    });
</script>
