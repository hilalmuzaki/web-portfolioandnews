@extends('layouts.headOperator.headOperator')
@section('title', 'Edit Profile of ' . $user->name)
@section('content')
    <section class="standard-layout-floating-navbar-section-1">
        <div class="space-y-5">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-u_dark_1 rounded-2xl lg:rounded-3xl">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-u_dark_1 rounded-2xl lg:rounded-3xl">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-u_dark_1 rounded-2xl lg:rounded-3xl">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

            <!-- Alert Message -->
            @if (session()->has('message'))
                @include('template.alertMessageGreen1')
            @endif

        </div>
    </section>
@endsection
