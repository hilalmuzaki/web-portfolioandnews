@extends('layouts.self.error.error')
@section('title', '500 | Server Error - Hilal Muzaki')
@section('content')
    <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-5">
        <x-css-danger class="size-28 lg:size-24" />
        <h1 class="text-3xl lg:text-5xl font-black">500 <span class="font-light">&verbar;</span> Server Error</h1>
    </div>
    <p class="standard-paragraph-1 text-center">Please wait a moment, we are fixing it.</p>
@endsection
