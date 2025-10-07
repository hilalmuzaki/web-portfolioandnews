@extends('layouts.operator.operator')
@section('title', 'Create Service - Hilal Muzaki')
@section('content')
    <section class="standard-layout-data-section-1">
        <form id="form" action="{{ route('servicePost.update', $service->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-5">
            @csrf
            @method('PUT')
            <div class="w-full flex-wrap items-center space-y-2">
                <label for="title" class="standard-label-data-1">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $service->title) }}"
                    class="standard-input-data-1">
                @error('title')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex-wrap items-center space-y-2">
                <label for="slug" class="standard-label-data-1">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $service->slug) }}"
                    class="standard-input-data-1">
                @error('slug')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex flex-wrap items-center space-y-2">
                <label class="standard-label-data-1">Current thumbnail</label>
                <img src="{{ asset('storage/' . $service->thumbnail) }}" alt="Current thumbnail"
                    class="aspect-video w-[50%] sm:w-[25%]">
            </div>

            <div class="w-full flex flex-wrap items-center space-y-2">
                <label class="standard-label-data-1">Edit thumbnail</label>
                <input type="file" name="thumbnail">
            </div>

            <div class="w-full flex-wrap items-center space-y-2">
                <label for="description" class="standard-label-data-1">Description</label>
                <textarea name="description" id="description" class="standard-input-data-1 h-[10rem]">{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex-wrap items-center space-y-2">
                <label for="price" class="standard-label-data-1">Price</label>
                <input type="text" name="price" id="price" value="{{ old('price', $service->price) }}"
                    class="standard-input-data-1">
                @error('price')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="submit-button-1">Post</button>
        </form>
    </section>
@endsection

@section('script')
    <script>
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');
        const checkSlug = "{{ route('checkSlugService') }}";

        title.addEventListener('change', function() {
            const titleValue = title.value;

            fetch(checkSlug + '?title=' + encodeURIComponent(titleValue))
                .then(response => response.json())
                .then(data => {
                    slug.value = data.slug;
                });
        });
    </script>
@endsection
