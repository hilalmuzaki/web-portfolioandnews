@extends('layouts.public.techMedia.web')
@section('title', 'About')
@section('content')
    <section class="w-full justify-center py-16 px-4 sm:px-32 lg:px-52 space-y-5">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="text-u_third text-[32px] sm:text-[48px] lg:text-[64px] font-extrabold text-center">About Us</H1>
                <p class="text-[16px] sm:text-[24px] lg:text-[32px] leading-[1.2] text-center">Tech Media presents the latest
                    news and insights on AI,
                    Gadget, Cyber Security, and Software Development. Stay up to date on the latest technology trends and
                    practical tips for the digital world.</p>
            </div>
            <div class="flex flex-col justify-center space-y-2.5">
                <a href="{{ route('techMedia.trends') }}"
                    class="standard-title-loop-1 text-center text-u_third hover:text-u_secondary">Trending News</a>
                <div class="w-full">
                    @if ($trends->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($trends as $post)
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
        </div>
    </section>
@endsection
