@extends('layouts.public.programming.web')
@section('title', 'Portfolio of Hilal Muzaki')
@section('content')
    <!-- portfolio section start -->
    <section class="standard-layout-first-section-1 bg-u_dark_1 text-u_light">
        <div class="space-y-10">
            {{-- programming portfolio --}}
            <div class="space-y-2.5">
                <H1 class="standard-title-1 font-bold">Portfolio</H1>
                <div class="w-full">
                    @if ($programmingPortfolio->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Portfolio not found',
                        ])
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($programmingPortfolio as $pp)
                                @include('template.public.loop.post1', [
                                    'show' => route('selfShow.pp', ['programmingPortfolio' => $pp->slug]),
                                    'thumbnail' => asset('storage/' . $pp->thumbnail),
                                    'title' => $pp->title,
                                    'time' => $pp->created_at,
                                    'admin' => $pp->user->name ?? 'Team',
                                    'view' => $pp->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            {{ $programmingPortfolio->links() }}
        </div>
    </section>
    <!-- portfolio section end -->
@endsection
