@extends('layouts.public.techMedia.web')
@section('title', 'Latest News - Tech Media')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-1">Latest News</H1>
                <div class="w-full">
                    @if ($latest->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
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
            {{ $latest->links() }}
        </div>
    </section>
@endsection
