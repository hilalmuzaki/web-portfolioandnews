@extends('layouts.public.techMedia.web')
@section('title', 'Software Development - Hilal Muzaki')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-loop-1">Software Development</H1>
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
            {{ $softwareDev->links() }}
        </div>
    </section>
@endsection
