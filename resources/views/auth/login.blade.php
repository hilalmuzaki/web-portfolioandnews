@extends('layouts.auth.auth')
@section('title', 'Login - Hilal Muzaki')
@section('content')
    <section class="flex w-[90%] fixed inset-0 place-content-center place-self-center justify-between bg-u_primary rounded-2xl lg:rounded-3xl shadow-xl shadow-u_third">
        <section class="hidden sm:block sm:w-[35%] rounded-l-3xl ml-auto mt-auto bottom-0 right-0">
            <img src="{{ asset('img/hilalmuzaki1.png') }}" alt="" class="pt-9 rounded-l-3xl">
        </section>
        <section
            class="w-full sm:w-[65%] bg-u_dark_1 px-4 sm:px-9 lg:px-16 pt-7 pb-10 sm:pt-5 sm:pb-10 rounded-2xl sm:rounded-l-none sm:rounded-r-3xl space-y-5 content-center">
            <h1 class="standard-title-page-admin-1">Login</h1>
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email or Username -->
                <div>
                    <x-input-label for="id_user" :value="__('Enter username or email')" />
                    <x-text-input id="id_user" class="block mt-1 w-full" type="text" name="id_user" :value="old('id_user')"
                        required autofocus autocomplete="id_user" />
                    <x-input-error :messages="$errors->get('id_user')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Enter your password')" />

                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                        autocomplete="current-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                            class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                            name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="mt-4">
                    <button type="submit" class="button-text-full-fixed-1">Login
                        Now</button>
                </div>
            </form>
        </section>
    </section>
@endsection
