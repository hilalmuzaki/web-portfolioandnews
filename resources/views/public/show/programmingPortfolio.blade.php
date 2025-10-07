@extends('layouts.public.programming.web')
@section('title', $programmingPortfolio->title . ' - Hilal Muzaki')
@section('content')
    <section class="w-full justify-center py-16 px-4 sm:px-32 lg:px-52 space-y-5">
        {{-- content --}}
        <div class="space-y-10">
            {{-- head --}}
            <div class="space-y-5">
                <div class="space-y-2.5">
                    <h1 class="standard-title-1">{{ $programmingPortfolio->title }}</h1>
                    <p class="standard-time-1">{{ $programmingPortfolio->created_at->diffForHumans() }} -
                        {{ $programmingPortfolio->user->name ?? 'Team' }} - {{ $programmingPortfolio->view_count }} views</p>
                    <div class="flex flex-wrap space-x-5">
                        <div class="flex px-3 py-1.5 rounded-full bg-u_third">
                            <p class="standard-extra-1">Project Type : {{ $programmingPortfolio->ppProjectType->name }}</p>
                        </div>
                        <div class="flex px-3 py-1.5 rounded-full bg-u_third">
                            <p class="standard-extra-1">Category : {{ $programmingPortfolio->ppCategory->name }}</p>
                        </div>
                    </div>
                </div>
                <img src="{{ asset('storage/' . $programmingPortfolio->thumbnail) }}"
                    alt="{{ $programmingPortfolio->title }}" title="{{ $programmingPortfolio->title }}"
                    class="aspect-video">
            </div>

            {{-- description --}}
            <div class="space-y-2.5">
                <div class="standard-paragraph-1">{!! $programmingPortfolio->description !!}</div>
            </div>

            <hr class="h-[1px] border-u_third border-opacity-50">

            <div class="flex flex-col space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">Service Suggestions</H1>
                    <a href="{{ route('programming.service') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($recom->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Service not found',
                        ])
                    @else<div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($recom as $post)
                                @include('template.public.loop.serviceProgramming1', [
                                    'show' => route('selfShow.servicePP', ['service' => $post->slug]),
                                    'thumbnail' => asset('storage/' . $post->thumbnail),
                                    'title' => $post->title,
                                    'price' => $post->price ?? '-',
                                    'view' => $post->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
