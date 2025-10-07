<a href="{{ $show }}">
    <div class="flex flex-wrap bg-u_secondary hover:bg-u_secondary/70 rounded-2xl sm:rounded-3xl h-fit">
        <div class="sm:w-2/3">
            <img src="{{ $thumbnail }}" alt="{{ $title }}"
                class="aspect-video rounded-t-2xl rounded-b-none sm:rounded-l-3xl sm:rounded-r-none">
        </div>
        <div class="sm:w-1/3 grid grid-cols-1 content-between p-4 sm:p-5 lg:p-6 space-y-[10px]">
            <div>
                <H1 class="standard-title-1 font-bold break-words line-clamp-2 sm:line-clamp-3 lg:line-clamp-6">
                    {{ $title }}</H1>
            </div>
            <div class="flex flex-row">
                <p class="standard-extra-1 line-clamp-1">{{ $time->diffForHumans() }} - {{ $admin }} -
                    @shortNumber($view) views</p>
            </div>
        </div>
    </div>
</a>
