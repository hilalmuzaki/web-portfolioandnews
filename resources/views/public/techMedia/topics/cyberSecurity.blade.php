@extends('layouts.public.techMedia.web')
@section('title', 'Cyber Security - Hilal Muzaki')
@section('content')
    <section class="standard-layout-article-first-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-loop-1">Cyber Security</H1>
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
            {{ $cyberSecurity->links() }}
        </div>
    </section>
@endsection
