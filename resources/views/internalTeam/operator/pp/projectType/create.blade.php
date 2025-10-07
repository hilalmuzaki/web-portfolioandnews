@extends('layouts.operator.operator')
@section('title', 'Create Project Type - Programming Portfolio - Hilal Muzaki')
@section('content')
    <section class="standard-layout-data-section-1">
        <form action="{{ route('ppProjectType.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-2">
                <label for="name" class="standard-label-data-1">Enter project type of Programming Portfolio</label>
                <input type="text" name="name" required class="standard-input-data-1">
            </div>
            <button type="submit" class="standard-submit-data-1">Add</button>
        </form>
    </section>
@endsection
