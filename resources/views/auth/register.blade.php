@extends('layouts.headOperator.headOperator')
@section('title', 'Add Member - Hilal Muzaki')
@section('content')
    <section class="standard-layout-floating-navbar-section-1">
        <div class="w-[95%] sm:w-[90%] lg:w-[60%] place-self-center">
            <div class="p-4 sm:p-8 bg-u_dark_1 rounded-2xl lg:rounded-3xl shadow-xl shadow-u_third space-y-5">
                <h1 class="standard-title-page-admin-1">Add New Member</h1>
                <form method="POST" action="{{ route('register') }}" class="">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                            required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Username -->
                    <div class="mt-4">
                        <x-input-label for="username" :value="__('Username')" />
                        <x-text-input id="username" class="block mt-1 w-full" type="text" name="username"
                            :value="old('username')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div class="mt-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                            :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Role -->
                    <div class="mt-4">
                        <x-input-label for="role" :value="__('Role')" />
                        <select name="role" id="role"
                            class="block mt-1 w-full bg-transparent border border-u_light rounded-xl">
                            <option class="bg-u_primary" value="headOperator">Head Operator</option>
                            <option class="bg-u_primary" value="operator">Operator</option>
                            <option class="bg-u_primary" value="admin">Admin</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" />

                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                            autocomplete="new-password" />

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="mt-4">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                            name="password_confirmation" required autocomplete="new-password" />

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-8">
                        <button type="submit"
                            class="w-full py-2 text-sm font-bold rounded-xl bg-u_third hover:bg-u_secondary text-u_light">Add
                            Member</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
