<div class="space-y-2.5">
    <h2 class="standard-title-loop-1">SA - Football Category</h2>
    <div class="space-y-10">
        <div class="div-before-table-1">
            <table class="w-full">
                <thead class="bg-u_primary">
                    <tr class="table-thead-tr-1">
                        <th class="px-5 py-3">No</th>
                        <th class="px-5 py-3">Name</th>
                        <th class="px-5 py-3">Creator</th>
                        <th class="px-5 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="table-tbody-1">
                    @if ($saFootballCategory->count())
                        @foreach ($saFootballCategory as $saFC)
                            <tr class="table-tbody-tr-1">
                                <td class="px-5 py-2 text-center">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-5 py-2">{{ $saFC->name }}</td>
                                <td class="px-5 py-2">{{ $saFC->user->name ?? 'Team' }}</td>
                                <td class="px-5 py-2 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-x-2">
                                        <a href="{{ route('saFootballCategory.edit', ['saFootballCategory' => $saFC->name]) }}"
                                            class="button-link-icon-fit-scale-110-1"><x-heroicon-s-pencil
                                                class="icon-1" /></a>
                                        <form action="{{ route('saFootballCategory.destroy', $saFC->id) }}"
                                            method="POST" class="delete-link-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">
                                                <x-heroicon-s-trash class="icon-1" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="table-tbody-tr-1">
                            <td class="table-td-empty-1" colspan="4">Empty</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        {{ $saFootballCategory->links() }}
    </div>
</div>
