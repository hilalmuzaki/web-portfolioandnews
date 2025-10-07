@extends('layouts.admin.admin')
@section('title', 'Create Programming Portfolio - Hilal Muzaki')
@section('content')
    <section class="standard-layout-data-section-1">
        <form id="form" action="{{ route('techArticle.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-5">
            @csrf
            <div class="w-full flex-wrap items-center space-y-2">
                <label for="title" class="standard-label-data-1">Title</label>
                <input type="text" name="title" id="title" class="standard-input-data-1">
                @error('title')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex-wrap items-center space-y-2">
                <label for="slug" class="standard-label-data-1">Slug</label>
                <input type="text" name="slug" id="slug" class="standard-input-data-1">
                @error('slug')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex-wrap items-center space-y-2">
                <label for="ta_topics_id" class="standard-label-data-1">Choose article topic</label>
                <select name="ta_topics_id" id="ta_topics_id" class="standard-input-data-1">
                    @foreach ($taTopic as $taTopic)
                        <option class="bg-u_secondary" value="{{ $taTopic->id }}">{{ $taTopic->name }}</option>
                    @endforeach
                </select>
                @error('ta_topics_id')
                    <span class="text-u_red_1">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex flex-wrap items-center space-y-2">
                <label for="thumbnail" class="standard-label-data-1">Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail" class="w-full">
                @error('thumbnail')
                    <span class="text-u_red_1">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex-wrap items-center space-y-2">
                <label for="srcThumbnail" class="standard-label-data-1">Source thumbnail</label>
                <input type="text" name="srcThumbnail" id="srcThumbnail" class="standard-input-data-1">
                @error('srcThumbnail')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex flex-col p-2 rounded-xl border border-u_third bg-u_light text-u_dark_1 space-y-2">
                <input id="content1" type="hidden" name="content1">
                <trix-editor input="content1" class="w-full"></trix-editor>
                @error('content1')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex flex-col p-2 rounded-xl border border-u_third bg-u_light text-u_dark_1 space-y-2">
                <input id="content2" type="hidden" name="content2">
                <trix-editor input="content2" class="w-full"></trix-editor>
                @error('content2')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="w-full flex flex-col p-2 rounded-xl border border-u_third bg-u_light text-u_dark_1 space-y-2">
                <input id="content3" type="hidden" name="content3">
                <trix-editor input="content3" class="w-full"></trix-editor>
                @error('content3')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="submit-button-1">Post</button>
        </form>
    </section>
@endsection

@section('script')
    <script src="{{ asset('js/trix.js') }}"></script>
    <script>
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');
        const checkSlug = "{{ route('checkSlugTA') }}";

        title.addEventListener('change', function() {
            const titleValue = title.value;

            fetch(checkSlug + '?title=' + encodeURIComponent(titleValue))
                .then(response => response.json())
                .then(data => {
                    slug.value = data.slug;
                });
        });
    </script>

    {{-- trix editor --}}
    <script>
        document.addEventListener("trix-attachment-add", async function(event) {
            const attachment = event.attachment;

            if (attachment.file) {
                try {
                    const formData = new FormData();
                    formData.append("file", attachment.file);
                    formData.append("_token", document.querySelector('meta[name="csrf-token"]').content);

                    const response = await fetch("{{ route('trixEditor.store') }}", {
                        method: "POST",
                        body: formData
                    });

                    const result = await response.json();

                    if (result.url) {
                        attachment.setAttributes({
                            url: result.url,
                            href: result.url
                        });
                    }
                } catch (error) {
                    console.error("failed to upload:", error);
                }
            }
        });

        document.addEventListener("trix-attachment-remove", async function(event) {
            const attachment = event.attachment;
            const url = attachment.getAttribute("url");

            if (url) {
                try {
                    const formData = new FormData();
                    formData.append("url", url);
                    formData.append("_token", document.querySelector('meta[name="csrf-token"]').content);

                    const response = await fetch("{{ route('trixEditor.destroy') }}", {
                        method: "POST",
                        body: formData
                    });

                    const result = await response.json();
                    console.log("file has been deleted:", result);
                } catch (error) {
                    console.error("failed to delete:", error);
                }
            }
        });
    </script>
@endsection
