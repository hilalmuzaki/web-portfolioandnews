@extends('layouts.public.techMedia.web')
@section('title', 'Gadget - Hilal Muzaki')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-loop-1">Gadget</H1>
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
            {{ $gadget->links() }}
        </div>
    </section>
@endsection
