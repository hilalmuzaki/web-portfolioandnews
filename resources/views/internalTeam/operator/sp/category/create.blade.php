@extends('layouts.operator.operator')
@section('title', 'Create Category - Sports Portfolio - Hilal Muzaki')
@section('content')
    <section class="standard-layout-data-section-1">
        <form action="{{ route('spCategory.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-2">
                <label for="name" class="standard-label-data-1">Enter category of Sports Portfolio</label>
                <input type="text" name="name" required class="standard-input-data-1">
            </div>
            <button type="submit" class="standard-submit-data-1">Add</button>
        </form>
    </section>
@endsection
