<nav
    class="fixed w-[90%] sm:w-[80%] lg:w-[70%] top-[2%] lg:top-[3%] place-content-center place-self-center bg-u_primary/90 text-u_light fill-u_light rounded-2xl lg:rounded-3xl">
    <div class="flex px-5 py-4 w-full justify-between items-center">
        <a href="{{ route('leader.home') }}" class="text-base sm:text-lg font-bold">Leader</a>
        <div class="flex flex-row items-center space-x-2">
            <x-navlinkLeader href="{{ route('leader.home') }}" :active="request()->routeIs('leader.home')"><x-heroicon-s-home
                    class="size-4 sm:size-6 lg:size-5" /></x-navlinkLeader>
            <x-navlinkLeader href="{{ route('leader.profileSelf') }}" :active="request()->routeIs('leader.profileSelf')"><x-uni-user-o
                    class="size-4 sm:size-6 lg:size-5" /></x-navlinkLeader>
            <x-navlinkLeader href="{{ route('register') }}" :active="request()->routeIs('register')"><x-uni-user-plus-o
                    class="size-4 sm:size-6 lg:size-5" /></x-navlinkLeader>
        </div>
    </div>
</nav>
