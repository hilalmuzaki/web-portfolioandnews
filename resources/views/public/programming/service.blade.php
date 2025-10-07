@extends('layouts.public.programming.web')
@section('title', 'Service - Hilal Muzaki')
@section('content')
    {{-- service section start --}}
    <section class="standard-layout-first-section-1 bg-u_dark_1 text-u_light">
        <div class="space-y-10">
            <div class="space-y-2.5">
                <H1 class="standard-title-1">Service</H1>
                <div class="w-full">
                    @if ($service->isEmpty())
                        @include('template.notFound1', [
                            'text' => 'Service not found',
                        ])
                    @else<div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                            @foreach ($service as $srv)
                                @include('template.public.loop.serviceProgramming1', [
                                    'show' => route('selfShow.servicePP', ['service' => $srv->slug]),
                                    'thumbnail' => asset('storage/' . $srv->thumbnail),
                                    'title' => $srv->title,
                                    'price' => $srv->price ?? '-',
                                    'view' => $srv->view_count,
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            {{ $service->links() }}
        </div>
    </section>
    {{-- service section end --}}
@endsection
