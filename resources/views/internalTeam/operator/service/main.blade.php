<div class="space-y-2.5">
    <h2 class="standard-title-loop-1">Service</h2>
    <div class="space-y-10">
        <div class="w-full">
            @if ($service->isEmpty())
                @include('template.notFound1', [
                    'text' => 'Service not found',
                ])
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($service as $srv)
                        @include('template.internalTeam.loop.productPost1', [
                            'thumbnail' => asset('storage/' . $srv->thumbnail),
                            'title' => $srv->title,
                            'price' => $srv->price,
                            'time' => $srv->created_at,
                            'admin' => $srv->user->name ?? 'Team',
                            'show' => route('service.show', ['service' => $srv->slug]),
                            'edit' => route('service.edit', ['service' => $srv->slug]),
                            'delete' => route('servicePost.destroy', $srv->id),
                        ])
                    @endforeach
                </div>
            @endif
        </div>
        {{ $service->links() }}
    </div>
</div>
