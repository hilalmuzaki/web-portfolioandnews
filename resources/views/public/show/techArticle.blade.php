@extends('layouts.public.techMedia.web')
@section('title', $techArticle->title . ' - Tech Media')
@section('content')
    <section class="pt-16 pb-4 sm:pb-10 px-4 sm:px-20 space-y-5 bg-u_primary">
        {{-- head --}}
        <div class="flex flex-col space-y-5">
            {{-- content --}}
            <div class="flex flex-wrap space-y-5 lg:space-y-0">
                <div class="lg:w-[40%] lg:pr-6 items-center space-y-2.5">
                    <h1 class="standard-title-1">{{ $techArticle->title }}</h1>
                    <p class="standard-time-1">{{ $techArticle->created_at->diffForHumans() }} -
                        {{ $techArticle->user->name ?? 'Team' }} - {{ $techArticle->view_count }} views</p>
                    <div class="flex flex-wrap space-x-5">
                        <div class="flex px-3 py-1.5 rounded-full bg-u_third">
                            <p class="standard-extra-1">Topic : {{ $techArticle->taTopic->name }}</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-[60%] h-full">
                    <img src="{{ asset('storage/' . $techArticle->thumbnail) }}" alt="{{ $techArticle->title }}"
                        title="{{ $techArticle->title }}" class="aspect-video h-full">
                </div>
            </div>
        </div>
    </section>
    <section class="flex flex-col px-4 sm:px-20 lg:px-48 pt-10 pb-12 space-y-5">
        {{-- description & ads --}}
        <div class="flex flex-col w-full">
            <div class="space-y-5">
                <div class="standard-paragraph-1">{!! $techArticle->content1 !!}</div>
                <div class="standard-paragraph-1">{!! $techArticle->content2 !!}</div>
                <div class="standard-paragraph-1">{!! $techArticle->content3 !!}</div>
            </div>
        </div>

        <hr class="h-[1px] border-u_third border-opacity-50">

        <div class="flex flex-col space-y-2.5">
            <div class="flex flex-row justify-between items-center">
                <H1 class="standard-title-loop-1">Trending News</H1>
                <a href="{{ route('techMedia.trends') }}" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($recom->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Article not found',
                    ])
                @else
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($recom as $post)
                            @include('template.public.loop.post1', [
                                'show' => route('selfShow.ta', ['techArticle' => $post->slug]),
                                'thumbnail' => asset('storage/' . $post->thumbnail),
                                'title' => $post->title,
                                'time' => $post->created_at,
                                'admin' => $post->user->name,
                                'view' => $post->view_count,
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
