<section >
    <div class="space-y-5">
        <div class="flex justify-between items-center space-x-2 sm:space-x-4">
            @include('template.button.back1')
            <div class="flex justify-center items-center space-x-2 sm:space-x-4">
                @include('template.button.actionPostAdmin.edit1')
                @include('template.button.actionPostAdmin.delete')
            </div>
        </div>
        <div class="space-y-[10px]">
            <h1 class="standard-title-1 font-thin">{{ $title }}</h1>
            <p class="standard-time-1">{{ $time }} - {{ $admin }}</p>
        </div>
        <img src="{{ $thumbnail }}" alt="{{ $altThumbnail }}" class="w-full aspect-video">
        <p class="standard-paragraph-1">{{ $description }}</p>
    </div>
</section>
