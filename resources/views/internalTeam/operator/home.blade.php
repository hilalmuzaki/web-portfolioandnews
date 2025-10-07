@extends('layouts.operator.operator')
@section('title', 'Dashboard Operator - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-5">
            <h1 class="standard-title-page-admin-1">Dashboard Operator</h1>
            {{-- content --}}
            <div class="space-y-10">
                <div id="service" class="content-section">
                    @include('internalTeam.operator.service.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="pp-project-type" class="content-section">
                    @include('internalTeam.operator.pp.projectType.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="pp-category" class="content-section">
                    @include('internalTeam.operator.pp.category.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="ta-topic" class="content-section">
                    @include('internalTeam.operator.ta.topic.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="sp-project-type" class="content-section">
                    @include('internalTeam.operator.sp.projectType.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="sp-category" class="content-section">
                    @include('internalTeam.operator.sp.category.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="sp-frame" class="content-section">
                    @include('internalTeam.operator.sp.frameRatio.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="sa-sports-type" class="content-section">
                    @include('internalTeam.operator.sa.sportsType.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="sa-football-category" class="content-section">
                    @include('internalTeam.operator.sa.footballCategory.main')
                </div>

                <x-garisPembatas1></x-garisPembatas1>

                <div id="sa-basketball-category" class="content-section">
                    @include('internalTeam.operator.sa.basketballCategory.main')
                </div>
            </div>

            <!-- Alert Message -->
            @if (session()->has('message'))
                @include('template.alertMessageGreen1')
            @endif

        </div>
    </section>
@endsection
