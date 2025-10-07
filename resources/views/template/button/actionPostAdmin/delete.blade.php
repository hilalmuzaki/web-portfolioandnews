<form action="{{ $delete }}" method="POST"
    class="delete-link-1">
    @csrf
    @method('DELETE')
    <button type="submit">
        <x-heroicon-s-trash class="icon-1" />
    </button>
</form>
