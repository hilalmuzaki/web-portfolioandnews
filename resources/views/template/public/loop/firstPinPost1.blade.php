<a href="{{ $show }}" class="lg:transition-transform lg:duration-200 lg:hover:scale-110">
    <article class="bg-u_secondary hover:bg-u_secondary/70 rounded-2xl h-fit">
        <img src="{{ $thumbnail }}" alt="{{ $title }}" class="w-full aspect-video rounded-t-2xl">
        <div class="flex flex-col px-3 pt-1 pb-3 space-y-1">
            <H1 class="standard-title-loop-post-1 line-clamp-2">{{ $title }}</H1>
            <p class="standard-extra-1 line-clamp-1">{{ $time->diffForHumans() }} - {{ $admin }} -
                @shortNumber($view) views</p>
        </div>
    </article>
</a>
