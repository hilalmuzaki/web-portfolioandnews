@extends('layouts.public.techMedia.web')
@section('title', 'Tech Media')
@section('content')
    <!-- hero section start -->
    <section class="pt-16 px-4 sm:px-20 pb-4 sm:pb-10 space-y-5 bg-u_primary">
        <div class="w-full flex flex-wrap justify-center space-y-5 lg:space-y-0 items-start">
            <div class="flex w-full lg:w-[60%] lg:pr-6">
                <div class="w-full">
                    @if ($firstPin->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        @foreach ($firstPin as $fp)
                            @include('template.public.loop.firstPinPost1', [
                                'show' => route('selfShow.ta', ['techArticle' => $fp->slug]),
                                'thumbnail' => asset('storage/' . $fp->thumbnail),
                                'title' => $fp->title,
                                'time' => $fp->created_at,
                                'admin' => $fp->user->name,
                                'view' => $fp->view_count,
                            ])
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="flex flex-col w-full lg:w-[40%] lg:pl-6 space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">Trending News</H1>
                    <a href="{{ route('techMedia.trends') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($sidePin->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                            @foreach ($sidePin as $sp)
                                @include('template.public.loop.post2', [
                                    'show' => route('selfShow.ta', ['techArticle' => $sp->slug]),
                                    'thumbnail' => asset('storage/' . $sp->thumbnail),
                                    'title' => $sp->title,
                                    'time' => $sp->created_at,
                                    'admin' => $sp->user->name,
                                    'view' => $sp->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- hero section end -->

    <!-- idk section start -->
    <section id="about" class="standard-layout-section-1 flex flex-row sm:space-y-0">
        <div class="flex flex-col w-full sm:pr-3 space-y-5">
            {{-- ai start --}}
            <div class="flex flex-col space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">About AI</H1>
                    <a href="{{ route('techMedia.topicsAI') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($ai->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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
            {{-- ai end --}}

            {{-- cyber security start --}}
            <div class="flex flex-col space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">About Cyber Security</H1>
                    <a href="{{ route('techMedia.topicsCyberSecurity') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($cyberSecurity->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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
            {{-- cyber security end --}}

            {{-- gadget start --}}
            <div class="flex flex-col space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">About Gadget</H1>
                    <a href="{{ route('techMedia.topicsGadget') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($gadget->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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
            {{-- gadget end --}}

            {{-- softwareDev start --}}
            <div class="flex flex-col space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">About Software Development</H1>
                    <a href="{{ route('techMedia.topicsSoftwareDev') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($softwareDev->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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
            {{-- softwareDev end --}}

            {{-- latest start --}}
            <div class="flex flex-col space-y-2.5">
                <div class="flex flex-row justify-between items-center">
                    <H1 class="standard-title-loop-1">Latest News</H1>
                    <a href="{{ route('techMedia.latest') }}" class="link-text-1">view more</a>
                </div>
                <div class="w-full">
                    @if ($latest->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($latest as $lt)
                                @include('template.public.loop.post1', [
                                    'show' => route('selfShow.ta', ['techArticle' => $lt->slug]),
                                    'thumbnail' => asset('storage/' . $lt->thumbnail),
                                    'title' => $lt->title,
                                    'time' => $lt->created_at,
                                    'admin' => $lt->user->name,
                                    'view' => $lt->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            {{-- latest end --}}
        </div>
    </section>
    <!-- idk section end -->
@endsection
