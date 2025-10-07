@extends('layouts.admin.admin')
@section('title', 'Dashboard Programming Portfolio - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <div class="flex flex-wrap justify-between items-center">
                    <h1 class="standard-title-page-admin-1">Programming Portfolio</h1>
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
            {{ $programmingPortfolio->links() }}

            <!-- Alert Message -->
            @if (session()->has('message'))
                @include('template.alertMessageGreen1')
            @endif
        </div>
    </section>
@endsection
