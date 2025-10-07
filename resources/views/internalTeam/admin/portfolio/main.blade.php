@extends('layouts.admin.admin')
@section('title', 'Dashboard Portfolio - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-2.5">
            <div class="flex flex-row justify-between items-center">
                <H1 class="standard-title-loop-1">Programming Portfolio</H1>
                <a href="{{ route('pp.main') }}" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($programmingPortfolio->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Portfolio not found',
                    ])
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($programmingPortfolio as $pp)
                            @include('template.internalTeam.loop.postAdmin1', [
                                'title' => $pp->title,
                                'thumbnail' => asset('storage/' . $pp->thumbnail),
                                'time' => $pp->created_at,
                                'admin' => $pp->user->username ?? 'Team',
                                'show' => route('pp.show', ['programmingPortfolio' => $pp->slug]),
                                'edit' => route('pp.edit', ['programmingPortfolio' => $pp->slug]),
                                'delete' => route('ppDestroy', $pp->id),
                            ])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
