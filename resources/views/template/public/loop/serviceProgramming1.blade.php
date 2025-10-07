<article class="bg-u_secondary rounded-2xl h-full">
    <img src="{{ $thumbnail }}" alt="{{ $title }}" class="w-full aspect-video rounded-t-2xl">
    <div class="flex flex-col px-3 pt-1 pb-3 space-y-2 place-content-between">
        <div class="space-y-1">
            <H1 class="standard-title-loop-post-1 line-clamp-1">{{ $title }}</H1>
            <p class="standard-title-loop-post-1 line-clamp-1">{{ $price }}</p>
            <p class="standard-extra-1 line-clamp-1">@shortNumber($view) views</p>
        </div>
        <div class="flex flex-row justify-between space-x-1">
            @php
                $phoneNumber = '6289612812239';

                $productTitle = $title;

                $fullMessage = "Hi Hilal, i need " . $productTitle . ". Let's discuss this";

                $encodedMessage = urlencode($fullMessage);

                $whatsappUrl = 'https://wa.me/' . $phoneNumber . '?text=' . $encodedMessage;
            @endphp

            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                class="button-text-full-fixed-2">Continue</a>
            <a href="{{ $show }}" class="button-link-icon-fit-fixed-2"><x-heroicon-o-arrow-right
                    class="size-[14px] sm:size-[16px]" /></a>
        </div>
    </div>
</article>
