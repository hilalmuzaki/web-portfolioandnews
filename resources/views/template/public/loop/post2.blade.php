<a href="{{ $show }}" class="lg:transition-transform lg:duration-200 lg:hover:scale-110">
    <article class="flex w-full items-center bg-u_secondary hover:bg-u_secondary/70 rounded-2xl h-fit">
        <div class="w-[35%]">
            <img src="{{ $thumbnail }}" alt="{{ $title }}" class="h-full aspect-video rounded-l-2xl">
        </div>
        <div class="w-[65%] px-3 py-2 space-y-1">
            <H1 class="standard-title-loop-post-1 line-clamp-1">{{ $title }}</H1>
            <p class="standard-extra-1 line-clamp-1">{{ $time->diffForHumans() }} - {{ $admin }} -
                @shortNumber($view) views</p>
        </div>
    </article>
</a>
