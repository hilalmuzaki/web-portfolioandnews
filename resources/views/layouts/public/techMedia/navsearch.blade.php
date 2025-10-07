<nav
    class="fixed w-[90%] sm:w-[80%] lg:w-[70%] top-[2%] lg:top-[3%] place-content-center place-self-center bg-u_primary/90 text-u_light fill-u_light rounded-2xl lg:rounded-3xl">
    <div class="flex w-full px-4 py-2 sm:py-3 justify-between items-center">
        <div class="">
            <a href="/"
                class="hover:bg-u_third transition-transform duration-200 hover:scale-110"><x-heroicon-o-arrow-small-left
                    class="size-4 lg:size-5 hover:text-u_third" /></a>
        </div>
        <div class="w-full">
            <form class="flex w-full justify-between items-center rounded-xl lg:rounded-2xl">
                <input type="search" id="search" name="search"
                    class="w-full mx-2 rounded-xl sm:rounded-2xl text-sm bg-transparent placeholder-u_light/80 appearance-none ring-transparent border-transparent focus:ring-transparent focus:border-transparent"
                    placeholder="Search here" />
                <button type="submit" class=""><x-uni-search-o
                        class="size-5 lg:size-6 hover:fill-u_third" /></button>
            </form>
        </div>
    </div>
</nav>
