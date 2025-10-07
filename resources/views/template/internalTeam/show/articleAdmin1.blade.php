<section class="w-full justify-center pt-[72px] sm:pt-8 pb-12 px-4 sm:px-12 lg:px-36 space-y-5">
    {{-- action button --}}
    <div class="flex flex-wrap justify-between items-center">
        <div class="justify-start">
            @include('template.button.back1')
        </div>
        <div class="flex justify-center items-center space-x-5">
            @include('template.button.actionPostAdmin.edit1')
            @include('template.button.actionPostAdmin.delete')
        </div>
        <div class="justify-end"></div>
    </div>

    <hr class="w-full my-4 border-u_third border-opacity-25">

    {{-- content --}}
    <div class="space-y-16">
        {{-- head --}}
        <div class="space-y-10">
            {{-- top head --}}
            <div class="space-y-2.5">
                <h1 class="standard-title-1">{{ $title }}</h1>
                <p class="standard-extra-1">&lpar;{{ $id }}&rpar; - {{ $time->diffForHumans() }} -
                    {{ $view }} views - &lpar;{{ $admin }}&rpar;</p>
            </div>
            {{-- thumbnail --}}
            <div class="flex-col items-center space-y-2.5">
                <img src="{{ asset('storage/' . $thumbnail) }}" alt="{{ $title }}" class="aspect-video">
                <p class="standard-time-1 text-center">{!! $srcThumbnail !!}</p>
            </div>
        </div>

        {{-- content --}}
        <div class="space-y-10">
            <div class="standard-paragraph-1">{!! $content1 !!}</div>
            <div class="standard-paragraph-1">{!! $content2 !!}</div>
            <div class="standard-paragraph-1">{!! $content3 !!}</div>
        </div>
    </div>
</section>
