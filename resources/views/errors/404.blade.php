@extends('layouts.self.error.error')
@section('title', '404 | Not Found - Hilal Muzaki')
@section('content')
    <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-5">
        <x-css-danger class="size-28 lg:size-24" />
        <h1 class="text-3xl lg:text-5xl font-black">404 <span class="font-light">&verbar;</span> Not Found</h1>
    </div>
    <p class="standard-paragraph-1 text-center">The page you are looking for was not found.</p>
@endsection
