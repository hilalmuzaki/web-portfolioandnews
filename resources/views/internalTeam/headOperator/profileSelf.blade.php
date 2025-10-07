@extends('layouts.headOperator.headOperator')
@section('title', 'Profile of ' . $user->name)
@section('content')
    <section class="standard-layout-floating-navbar-section-1">
        <div class="w-[95%] sm:w-[90%] lg:w-[60%] place-self-center">
            <div class="p-4 sm:p-8 bg-u_dark_1 rounded-2xl lg:rounded-3xl shadow-xl shadow-u_third space-y-5">
                <h1 class="standard-title-page-admin-1">Profile of {{ $user->name }}</h1>

                <div class="space-y-1">
                    <h2 class="standard-extra-1">Username</h2>
                    <p class="standard-paragraph-1"><span class="font-bold">{{ $user->username }}</span></p>
                </div>

                <div class="space-y-1">
                    <h2 class="standard-extra-1">Name</h2>
                    <p class="standard-paragraph-1"><span class="font-bold">{{ $user->name }}</span></p>
                </div>

                <div class="space-y-1">
                    <h2 class="standard-extra-1">Email</h2>
                    <p class="standard-paragraph-1"><span class="font-bold">{{ $user->email }}</span></p>
                </div>

                <div class="space-y-1">
                    <h2 class="standard-extra-1">Role</h2>
                    <p class="standard-paragraph-1"><span class="font-bold">{{ $user->role }}</span></p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('profile.edit', ['user' => $user->username]) }}"
                        class="leading-normal text-[12px] sm:text-[13px] lg:text-[14px] font-normal text-u_green_1 hover:text-u_secondary">Edit
                        account</a>


                    <a href="{{ route('headOperator.profileUser', ['user' => $user->username]) }}"
                        class="button-text-fit-fixed-1">Internal
                        Team Profile</a>

                    <form action="{{ route('sendResetLink') }}" method="POST">
                        @csrf
                        <p class="leading-normal text-[12px] sm:text-[13px] lg:text-[14px] font-normal text-u_light">
                            Forgot your password? <button type="submit"
                                class="leading-normal text-[12px] sm:text-[13px] lg:text-[14px] font-normal text-u_third hover:text-u_secondary cursor-pointer">Click
                                here.</button>
                        </p>

                    </form>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="button-only-text-red-1">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
