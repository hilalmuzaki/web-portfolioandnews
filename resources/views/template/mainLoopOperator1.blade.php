<div class="space-y-[10px]">
    <h2 class="standard-title-1">{{ $title }}</h2>
    <table class="w-full">
        <thead class="bg-u_primary">
            <tr class="text-sm lg:text-lg font-bold">
                <th class="w-[15%] rounded-l-2xl">No</th>
                <th class="w-[60%] py-3 border-x border-u_light">Name</th>
                <th class="w-[25%] rounded-r-2xl">Action</th>
            </tr>
        </thead>
        <tbody>
            @if ($data->count())
                @foreach ( $data as $data )
                    <tr>
                        <td class="text-center py-2 border-b border-u_third border-opacity-50">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-5 py-2 border-b border-u_third border-opacity-50">{{ $data->name }}</td>
                        <td class="px-5 py-2 space-x-2 border-b border-u_third border-opacity-50 flex">
                            <a href="{{ url($edit . '/' . $data->name) }}"
                                class="px-1.5 sm:px-2 py-1 bg-u_third hover:bg-u_secondary rounded-xl flex items-center transition-transform duration-200 hover:scale-125"><x-heroicon-s-pencil
                                    class="size-4 lg:size-5 fill-u_light" /></a>
                            <form action="{{ route($controllerName, $data->id) }}" method="POST"
                                class="px-1.5 sm:px-2 py-1 bg-u_red_2 hover:bg-u_red_hover_1 rounded-xl flex items-center transition-transform duration-200 hover:scale-125">
                                @csrf
                                @method('DELETE')
                                <button type="submit">
                                    <x-heroicon-s-trash class="size-4 lg:size-5 fill-u_light" />
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="text-center">Empty</td>
                    <td class="text-center">Empty</td>
                    <td class="text-center">Empty</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
