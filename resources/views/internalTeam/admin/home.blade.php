@extends('layouts.admin.admin')
@section('title', 'Dashboard Admin - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-5">
            <h1 class="standard-title-page-admin-1">Dashboard Admin</h1>
            <div class="space-y-10">
                <div class="space-y-2.5">
                    <div class="flex flex-row justify-between items-center">
                        <H1 class="standard-title-loop-1">Portfolio</H1>
                        <a href="{{ route('pp.main') }}" class="link-text-1">view more</a>
                    </div>
                    <div class="w-full">
                        @if ($programmingPortfolio->isEmpty())
                            @include('template.notFound1', [
                                'text' => 'Portfolio not found',
                            ])
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-7">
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

                <x-garisPembatas1></x-garisPembatas1>

                <div class="space-y-2.5">
                    <div class="flex flex-row justify-between items-center">
                        <H1 class="standard-title-loop-1">Article</H1>
                        <a href="{{ route('ta.main') }}" class="link-text-1">view more</a>
                    </div>
                    <div class="w-full">
                        @if ($techArticle->isEmpty())
                            @include('template.notFound1', [
                                'text' => 'Article not found',
                            ])
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-7">
                                @foreach ($techArticle as $ta)
                                    @include('template.internalTeam.loop.postAdmin1', [
                                        'title' => $ta->title,
                                        'thumbnail' => asset('storage/' . $ta->thumbnail),
                                        'time' => $ta->created_at,
                                        'admin' => $ta->user->username,
                                        'show' => route('ta.show', ['techArticle' => $ta->slug]),
                                        'edit' => route('ta.edit', ['techArticle' => $ta->slug]),
                                        'delete' => route('taDestroy', $ta->id),
                                    ])
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
