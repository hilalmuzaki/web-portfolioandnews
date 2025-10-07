@extends('layouts.operator.operator')
@section('title', 'Profile of ' . $user->name)
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-5">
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

            <a href="{{ route('operator.profileUser', ['user' => $user->username]) }}"
                class="button-text-fit-fixed-1">Internal
                Team Profile</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="button-only-text-red-1">Logout</button>
            </form>
        </div>
    </section>
@endsection
