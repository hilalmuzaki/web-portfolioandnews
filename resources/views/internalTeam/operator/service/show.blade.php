@extends('layouts.operator.operator')
@section('title', $service->title . ' - Service')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-5">
            {{-- action button --}}
            <div class="flex flex-wrap justify-between items-center">
                <div class="justify-start">
                    @include('template.button.back1', [
                        'back' => route('operator.home'),
                    ])
                </div>
                <div class="flex justify-center items-center space-x-5">
                    @include('template.button.actionPostAdmin.edit1', [
                        'edit' => route('service.edit', ['service' => $service->slug]),
                    ])
                    @include('template.button.actionPostAdmin.delete', [
                        'delete' => route('servicePost.destroy', $service->id),
                    ])
                </div>
                <div class="justify-end"></div>
            </div>

            <hr class="w-full my-4 border-u_third border-opacity-25">

            {{-- show --}}
            <div class="flex flex-wrap space-y-5 lg:space-y-0">
                <div class="lg:w-[60%] lg:pr-6 space-y-5">
                    <img src="{{ asset('storage/' . $service->thumbnail) }}" alt="{{ $service->title }}"
                        class="aspect-video">
                    <div class="space-y-1">
                        <h1 class="standard-title-1">{{ $service->title }}</h1>
                        <p class="standard-paragraph-1">{{ $service->price }}</p>
                        <p class="standard-extra-1">&lpar;{{ $service->id }}&rpar; -
                            {{ $service->created_at->diffForHumans() }} -
                            {{ $service->view_count }} views - &lpar;{{ $service->user->username ?? 'Team' }}&rpar;</p>
                    </div>
                </div>
                <div class="lg:w-[40%] lg:pl-6 space-y-5">
                    <p class="standard-paragraph-1">{{ $service->description }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
