@extends('layouts.public.techMedia.search')
@section('title', 'Search Article ' . $searchResult)
@section('content')
    <section class="standard-layout-floating-navbar-section-1">
        <div class="space-y-5">
            {{-- search result --}}
            @if ($searchResult)
                <div class="space-y-2.5">
                    <H1 class="standard-title-1 font-bold">Search result for : {{ $searchResult }}</H1>

                    @if ($techArticle->isEmpty())
                        <p class="standard-paragraph-1 pb-20 lg:pb-10">No results found.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($techArticle as $ta)
                                @include('template.public.loop.post1', [
                                    'show' => route('selfShow.ta', ['techArticle' => $ta->slug]),
                                    'thumbnail' => asset('storage/' . $ta->thumbnail),
                                    'title' => $ta->title,
                                    'time' => $ta->created_at,
                                    'admin' => $ta->user->name,
                                    'view' => $ta->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                {{-- popular tech article --}}
                <div class="space-y-2.5">
                    <div class="flex flex-row justify-between items-center">
                        <H1 class="standard-title-1">Trending News</H1>
                        <a href="{{ route('techMedia.trends') }}" class="link-text-1">view more</a>
                    </div>
                    <div class="w-full">
                        @if ($techArticle->isEmpty())
                            @include('template.notFound1', [
                                'text' => 'Article not found',
                            ])
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                @foreach ($techArticle as $ta)
                                    @include('template.public.loop.post1', [
                                        'show' => route('selfShow.ta', ['techArticle' => $ta->slug]),
                                        'thumbnail' => asset('storage/' . $ta->thumbnail),
                                        'title' => $ta->title,
                                        'time' => $ta->created_at,
                                        'admin' => $ta->user->name,
                                        'view' => $ta->view_count,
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
