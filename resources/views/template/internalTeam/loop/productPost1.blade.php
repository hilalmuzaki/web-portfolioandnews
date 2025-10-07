<article class="bg-u_secondary rounded-2xl">
    <img src="{{ $thumbnail }}" alt="{{ $title }}" class="w-full aspect-video rounded-t-2xl">
    <div class="px-3 pt-1 pb-3 space-y-1">
        <H1 class="standard-title-loop-post-1 line-clamp-1">{{ $title }}</H1>
        <p class="standard-title-loop-post-1 line-clamp-1">{{ $price }}</p>
        <p class="standard-time-1 line-clamp-1">{{ $time }} - {{ $admin }}</p>
    </div>
    <div class="flex px-3 pb-3 space-x-2">
        @include('template.button.actionPostAdmin.show2')
        @include('template.button.actionPostAdmin.edit2')
        @include('template.button.actionPostAdmin.delete')
    </div>
</article>
