@extends('layouts.public.techMedia.web')
@section('title', 'Trending News - Tech Media')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-1">Trending News</H1>
                <div class="w-full">
                    @if ($trends->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($trends as $tr)
                                @include('template.public.loop.post1', [
                                    'show' => route('selfShow.ta', ['techArticle' => $tr->slug]),
                                    'thumbnail' => asset('storage/' . $tr->thumbnail),
                                    'title' => $tr->title,
                                    'time' => $tr->created_at,
                                    'admin' => $tr->user->name,
                                    'view' => $tr->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            {{ $trends->links() }}
        </div>
    </section>
@endsection
