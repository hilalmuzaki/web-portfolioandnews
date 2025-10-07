@extends('layouts.admin.admin')
@section('title', 'Dashboard Tech Article - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <div class="flex flex-wrap justify-between items-center">
                    <div class="flex flex-wrap justify-between items-center">
                        <h1 class="standard-title-page-admin-1">Tech Article</h1>
                    </div>
                </div>
                <div class="w-full">
                    @if ($techArticle->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Article not found',
                        ])
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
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
            {{ $techArticle->links() }}

            <!-- Alert Message -->
            @if (session()->has('message'))
                @include('template.alertMessageGreen1')
            @endif
        </div>
    </section>
@endsection
