@extends('layouts.operator.operator')
@section('title', 'Edit Project Type - Sports Portfolio - Hilal Muzaki')
@section('content')
    <section class="standard-layout-data-section-1">
        <form action="{{ route('spProjectType.update', $spProjectType->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label for="name" class="standard-label-data-1">Edit project type of Sports Portfolio</label>
                <input type="text" id="name" name="name" value="{{ old('name', $spProjectType->name) }}" class="standard-input-data-1">
            </div>
            <button type="submit" class="standard-submit-data-1">Update</button>
        </form>
    </section>
@endsection
