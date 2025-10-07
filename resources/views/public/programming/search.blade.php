@extends('layouts.public.programming.search')
@section('title', 'Search Portfolio & Service - Hilal Muzaki')
@section('content')
    <section class="standard-layout-floating-navbar-section-1">
        <div class="space-y-5">
            {{-- search result --}}
            @if ($searchResult)
                <div class="space-y-[10px]">
                    <H1 class="standard-title-1 font-bold">Search result for : {{ $searchResult }}</H1>

                    @if ($programmingPortfolio->isEmpty() && $service->isEmpty())
                        <p class="standard-paragraph-1 pb-20 lg:pb-10">No results found.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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

                            @foreach ($service as $srv)
                                @include('template.public.loop.serviceProgramming1', [
                                    'show' => route('selfShow.servicePP', ['service' => $srv->slug]),
                                    'thumbnail' => asset('storage/' . $srv->thumbnail),
                                    'title' => $srv->title,
                                    'price' => $srv->price ?? '-',
                                    'view' => $srv->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                {{-- popular portfolio --}}
                <div class="space-y-2.5">
                    <div class="flex flex-row justify-between items-center">
                        <H1 class="standard-title-1">Popular Portfolio</H1>
                        <a href="{{ route('programming.portfolio') }}" class="link-text-1">view more</a>
                    </div>
                    <div class="w-full">
                        @if ($programmingPortfolio->isEmpty())
                            @include('template.notFound1', [
                                'text' => 'Portfolio not found',
                            ])
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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

                {{-- popular service --}}
                <div class="space-y-2.5">
                    <div class="flex flex-row justify-between items-center">
                        <H1 class="standard-title-1">Popular Service</H1>
                        <a href="{{ route('programming.service') }}" class="link-text-1">view more</a>
                    </div>
                    <div class="w-full">
                        @if ($service->isEmpty())
                            @include('template.notFound1', [
                                'text' => 'Service not found',
                            ])
                        @else
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                                @foreach ($service as $srv)
                                    @include('template.public.loop.serviceProgramming1', [
                                        'show' => route('selfShow.servicePP', ['service' => $srv->slug]),
                                        'thumbnail' => asset('storage/' . $srv->thumbnail),
                                        'title' => $srv->title,
                                        'price' => $srv->price ?? '-',
                                        'view' => $srv->view_count,
                                    ])
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

    </section>
@endsection
