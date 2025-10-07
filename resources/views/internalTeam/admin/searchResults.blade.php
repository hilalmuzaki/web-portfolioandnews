@extends('layouts.admin.admin')
@section('title', 'Search ' . $searchResult . ' - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-[10px]">

            <H1 class="standard-title-1 font-bold">Search result for : {{ $searchResult }}</H1>

            @if ($programmingPortfolio->isEmpty() && $techArticle->isEmpty())
                <p class="standard-paragraph-1 pb-20 lg:pb-10">No results found.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-7">
                    @foreach ($programmingPortfolio as $pp)
                        @include('template.internalTeam.loop.postAdmin1', [
                            'title' => $pp->title,
                            'thumbnail' => asset('storage/' . $pp->thumbnail),
                            'time' => $pp->created_at,
                            'admin' => $pp->user->name ?? 'Team',
                            'show' => route('pp.show', ['programmingPortfolio' => $pp->slug]),
                            'edit' => route('pp.edit', ['programmingPortfolio' => $pp->slug]),
                            'delete' => route('ppDestroy', $pp->id),
                        ])
                    @endforeach

                    @foreach ($techArticle as $ta)
                        @include('template.internalTeam.loop.postAdmin1', [
                            'title' => $ta->title,
                            'thumbnail' => asset('storage/' . $ta->thumbnail),
                            'time' => $ta->created_at,
                            'admin' => $ta->user->name,
                            'show' => route('ta.show', ['techArticle' => $ta->slug]),
                            'edit' => route('ta.edit', ['techArticle' => $ta->slug]),
                            'delete' => route('taDestroy', $ta->id),
                        ])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
