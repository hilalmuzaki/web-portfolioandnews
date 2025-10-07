@extends('layouts.public.programming.web')
@section('title', $service->title . ' - Hilal Muzaki')
@section('content')
    <section class="standard-layout-first-section-1">
        <div class="space-y-5">
            <div class="flex flex-wrap sm:h-[500px] lg:h-[650px] space-y-5 sm:space-y-0">
                <div class="sm:w-[60%] sm:pr-6 h-full overflow-y-auto space-y-5">
                    <div class="">
                        <img src="{{ asset('storage/' . $service->thumbnail) }}" alt="{{ $service->title }}"
                            title="{{ $service->title }}" class="aspect-video">
                    </div>
                    <div class="space-y-1">
                        <h1 class="standard-title-1">{{ $service->title }}</h1>
                        <p class="standard-paragraph-1">{{ $service->price }}</p>
                        <p class="standard-extra-1">{{ $service->view_count }} views</p>
                    </div>
                    <div class="">
                        @php
                            $phoneNumber = '6289612812239';

                            $productTitle = $service->title;

                            $fullMessage = 'Hi Hilal, i need ' . $productTitle . ". Let's discuss this";

                            $encodedMessage = urlencode($fullMessage);

                            $whatsappUrl = 'https://wa.me/' . $phoneNumber . '?text=' . $encodedMessage;
                        @endphp

                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                            class="button-text-full-fixed-1">Continue</a>
                    </div>
                </div>
                <div
                    class="sm:w-[40%] sm:pl-10 sm:pr-4 h-full overflow-y-auto scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-400">
                    <p class="standard-paragraph-1">{!! nl2br(e($service->description)) !!}</p>
                </div>
            </div>
            <hr class="h-[1px] border-u_third border-opacity-50">
            <div class="flex flex-col space-y-[10px]">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">Portfolio</H1>
                    <a href="{{ route('programming.portfolio') }}" class="link-text-1">view more</a>
                </div>
                @if ($programmingPortfolio->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Portfolio not found',
                    ])
                @else
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($programmingPortfolio as $pp)
                            @include('template.public.loop.post1', [
                                'show' => route('selfShow.pp', ['programmingPortfolio' => $pp->slug]),
                                'thumbnail' => asset('storage/' . $pp->thumbnail),
                                'title' => $pp->title,
                                'time' => $pp->created_at,
                                'admin' => $pp->user->name ?? 'Team',
                                'view' => $pp->view_count,
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
