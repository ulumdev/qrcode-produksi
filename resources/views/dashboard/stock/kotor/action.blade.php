<div class="flex justify-center space-x-2">
    <a href="{{ route('stock-kotor.sortir.form', $item->id) }}"
        class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        Sortir
    </a>

    <form action="{{ route('stock-kotor.destroy', $item->id) }}" method="POST" class="inline-block delete-form">
        @csrf
        @method('DELETE')
        <button type="button"
            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm btn-delete">
            Hapus
        </button>
    </form>
</div>
