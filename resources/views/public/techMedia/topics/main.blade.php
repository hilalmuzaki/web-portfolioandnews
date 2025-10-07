@extends('layouts.public.techMedia.web')
@section('title', 'All Topics - Hilal Muzaki')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-2.5">
            <div class="flex flex-row justify-between items-center">
                <H1 class="standard-title-loop-1">Artificial Intelligence</H1>
                <a href="/tech-media/topics/ai" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($ai->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Article not found',
                    ])
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($ai as $aiPost)
                            @include('template.public.loop.post1', [
                                'show' => route('selfShow.ta', ['techArticle' => $aiPost->slug]),
                                'thumbnail' => asset('storage/' . $aiPost->thumbnail),
                                'title' => $aiPost->title,
                                'time' => $aiPost->created_at,
                                'admin' => $aiPost->user->name,
                                'view' => $aiPost->view_count,
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-2.5">
            <div class="flex flex-row justify-between items-center">
                <H1 class="standard-title-loop-1">Cyber Security</H1>
                <a href="/tech-media/topics/cyber-security" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($cyberSecurity->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Article not found',
                    ])
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($cyberSecurity as $cs)
                            @include('template.public.loop.post1', [
                                'show' => route('selfShow.ta', ['techArticle' => $cs->slug]),
                                'thumbnail' => asset('storage/' . $cs->thumbnail),
                                'title' => $cs->title,
                                'time' => $cs->created_at,
                                'admin' => $cs->user->name,
                                'view' => $cs->view_count,
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-2.5">
            <div class="flex flex-row justify-between items-center">
                <H1 class="standard-title-loop-1">Gadget</H1>
                <a href="/tech-media/topics/gadget" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($gadget->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Article not found',
                    ])
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($gadget as $gPost)
                            @include('template.public.loop.post1', [
                                'show' => route('selfShow.ta', ['techArticle' => $gPost->slug]),
                                'thumbnail' => asset('storage/' . $gPost->thumbnail),
                                'title' => $gPost->title,
                                'time' => $gPost->created_at,
                                'admin' => $gPost->user->name,
                                'view' => $gPost->view_count,
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-2.5">
            <div class="flex flex-row justify-between items-center">
                <H1 class="standard-title-loop-1">Software Development</H1>
                <a href="/tech-media/topics/software-development" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($softwareDev->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Article not found',
                    ])
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($softwareDev as $sd)
                            @include('template.public.loop.post1', [
                                'show' => route('selfShow.ta', ['techArticle' => $sd->slug]),
                                'thumbnail' => asset('storage/' . $sd->thumbnail),
                                'title' => $sd->title,
                                'time' => $sd->created_at,
                                'admin' => $sd->user->name,
                                'view' => $sd->view_count,
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
