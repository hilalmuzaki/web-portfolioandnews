@extends('layouts.public.techMedia.web')
@section('title', 'Artificial Intelligence - Hilal Muzaki')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-loop-1">Artificial Intelligence</H1>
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
            {{ $ai->links() }}
        </div>
    </section>
@endsection
