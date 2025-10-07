<nav>
    <div class="fixed top-0 items-center">
        <div id="menuMobile"
            class="hidden transform transition-all duration-200 ease-in-out w-[65%] sm:w-[25%] lg:w-[20%] bg-u_dark_2 text-u_light px-4 pt-6 pb-12 fixed top-0 bottom-0 overflow-y-auto scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-400 z-50 sm:block">
            <div class="h-full flex flex-col space-y-7">
                <div class="flex justify-between space-x-2 items-center">
                    <a href="{{ route('operator.home') }}">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('img/iconwebsite1.png') }}" alt=""
                                class="size-6 rounded-full border border-u_third">
                            <H1 class="text-base sm:text-lg font-bold">Operator</H1>
                        </div>
                    </a>
                    <button type="button" id="closeButton" aria-controls="menuMobile" aria-expanded="false"
                        class="sm:hidden text-u_light hover:text-u_third">
                        <x-heroicon-o-x-mark class="size-5" />
                    </button>
                </div>
                <div class="space-y-2 sm:space-y-3">
                    <div class="space-y-1">
                        {{-- create data --}}
                        <button type="button" id="createButtonOperatorNav" aria-controls="createOperatorNav"
                            aria-expanded="false"
                            class="w-full flex text-sm p-1.5 gap-x-3 items-center rounded-lg sm:rounded-xl font-bold hover:bg-u_third">
                            <x-bi-plus-square-dotted class="size-4" />Create
                            Data
                        </button>
                        {{-- Home --}}
                        <x-navlinkadmin href="{{ route('operator.home') }}" :active="request()->routeIs('operator.home')"><x-heroicon-s-home
                                class="size-4" />Home</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- service --}}
                    <div class="space-y-1">
                        <x-navlinkadmin href="{{ route('operator.home') . '#service' }}">Service</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- programming portfolio --}}
                    <div class="space-y-1">
                        <h1 class="standard-title-menu-nav-1">Programming Portfolio</h1>
                        {{-- project type --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#pp-project-type' }}">Project
                            Type</x-navlinkadmin>
                        {{-- category --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#pp-category' }}">Category</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- tech article --}}
                    <div class="space-y-1">
                        <h1 class="standard-title-menu-nav-1">Tech Article</h1>
                        {{-- topic --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#ta-topic' }}">Topic</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- sports portfolio --}}
                    <div class="space-y-1">
                        <h1 class="standard-title-menu-nav-1">Sports Portfolio</h1>
                        {{-- project type --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#sp-project-type' }}">Project
                            Type</x-navlinkadmin>
                        {{-- category --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#sp-category' }}">Category</x-navlinkadmin>
                        {{-- frame ratio --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#sp-frame' }}">Frame
                            Ratio</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- sports article --}}
                    <div class="space-y-1">
                        <h1 class="standard-title-menu-nav-1">Sports Article</h1>
                        {{-- sports type --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#sa-sports-type' }}">Sports
                            Type</x-navlinkadmin>
                        {{-- football category --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#sa-football-category' }}">Football
                            Category</x-navlinkadmin>
                        {{-- basketball category --}}
                        <x-navlinkadmin href="{{ route('operator.home') . '#sa-basketball-category' }}">Basketball
                            Category</x-navlinkadmin>
                    </div>
                    <x-garisPembatas1></x-garisPembatas1>
                    {{-- profile --}}
                    <div class="pb-12">
                        <x-navlinkadmin href="{{ route('operator.profileSelf') }}" :active="request()->routeIs('operator.profileSelf')"><x-uni-user-o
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
        id="createOperatorNav">
        <div
            class="bg-u_dark_1 shadow-u_third shadow-xl grid-cols-1 items-center px-4 pt-4 pb-8 sm:px-9 sm:pt-9 sm:pb-16 space-y-5 rounded-2xl lg:rounded-3xl">
            <div class="w-full flex justify-between items-center space-x-5">
                <h1 class="standard-title-1">Create Attribute Data</h1>
                <button type="button" id="closeCreateButtonOperatorNav" aria-controls="createOperatorNav"
                    aria-expanded="false"><x-bi-x-lg class="size-4 hover:fill-u_third" /></button>
            </div>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                {{-- service --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">Service</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('service.create'),
                    ])
                </div>

                {{-- pp - project type --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">PP - Project Type</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('ppProjectType.create'),
                    ])
                </div>

                {{-- pp - category --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">PP - Category</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('ppCategory.create'),
                    ])
                </div>

                {{-- ta - topic --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">TA - Topic</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('taTopic.create'),
                    ])
                </div>

                {{-- sp - project type --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">SP - Project Type</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('spProjectType.create'),
                    ])
                </div>

                {{-- sp - category --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">SP - Category</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('spCategory.create'),
                    ])
                </div>

                {{-- sp - frame ratio --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">SP - Frame Ratio</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('spFrame.create'),
                    ])
                </div>

                {{-- sa - sports type --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">SA - Sports Type</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('saSportsType.create'),
                    ])
                </div>

                {{-- sa - football category --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">SA - Football Category</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('saFootballCategory.create'),
                    ])
                </div>

                {{-- sa - basketball category --}}
                <div class="space-y-[10px]">
                    <h2 class="standard-paragraph-1"><span class="font-bold">SA - Basketball Category</span></h2>
                    @include('template.button.actionPostAdmin.createNavOperator1', [
                        'create' => route('saBasketballCategory.create'),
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

    const createButtonOperatorNav = document.getElementById(
        "createButtonOperatorNav"
    );
    const closeCreateButtonOperatorNav = document.getElementById(
        "closeCreateButtonOperatorNav"
    );
    const createOperatorNav = document.getElementById("createOperatorNav");

    createButtonOperatorNav.addEventListener("click", function() {
        createOperatorNav.classList.toggle("hidden");

        const isExpanded =
            createButtonOperatorNav.getAttribute("aria-expanded") === "true";
        createButtonOperatorNav.setAttribute("aria-expanded", !isExpanded);
    });

    closeCreateButtonOperatorNav.addEventListener("click", function() {
        createOperatorNav.classList.add("hidden");

        const isExpanded =
            closeCreateButtonOperatorNav.getAttribute("aria-expanded") === "true";
        closeCreateButtonOperatorNav.setAttribute("aria-expanded", !isExpanded);
    });

    document.addEventListener("click", function(e) {
        if (!createOperatorNav.contains(e.target) && !createButtonOperatorNav.contains(e.target)) {
            createOperatorNav.classList.add("hidden");
            createButtonOperatorNav.setAttribute("aria-expanded", "false");
        }
    });
</script>
