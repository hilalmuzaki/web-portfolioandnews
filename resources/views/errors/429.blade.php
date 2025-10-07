@extends('layouts.self.error.error')
@section('title', '429 | Too Many Requests - Hilal Muzaki')
@section('content')
    <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-5">
        <x-css-danger class="size-28 lg:size-24" />
        <h1 class="text-3xl lg:text-5xl font-black">429 <span class="font-light">&verbar;</span> Too Many Requests</h1>
    </div>
@endsection
