@extends('layouts.self.error.error')
@section('title', '403 | Forbidden - Hilal Muzaki')
@section('content')
    <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-5">
        <x-css-danger class="size-28 lg:size-24" />
        <h1 class="text-3xl lg:text-5xl font-black">403 <span class="font-light">&verbar;</span> Forbidden</h1>
    </div>
    <p class="standard-paragraph-1 text-center">You don&apos;t have permission to access this page!</p>
@endsection
