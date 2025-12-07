<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />

        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <div class="flex justify-end mb-4">
                @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                    <a href="{{ route('stock-kotor.create') }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Stok Kotor
                    </a>
                @endif
            </div>

            <table class="w-full border border-gray-300 table-responsive">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">No Ball</th>
                        <th class="border p-2 text-left">Varietas</th>
                        <th class="border p-2 text-left">Kelompok</th>
                        <th class="border p-2 text-right">Qty</th>
                        <th class="border p-2 text-left">Satuan</th>
                        <th class="border p-2 text-left">Status</th>
                        <th class="border p-2 text-left">Created By</th>
                        @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                        <th>Sortir</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2">{{ $item->no_ball }}</td>
                            <td class="border p-2">{{ $item->master_varietas->jenis_varietas }}</td>
                            <td class="border p-2">{{ $item->master_varietas->kelompok->nama }}</td>
                            <td class="border p-2 text-right">{{ number_format($item->qty,1,',','.') }}</td>
                            <td class="border p-2">{{ $item->satuan->nama_satuan }}</td>
                            <td class="border p-2">
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $item->status == 'available' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="border p-2">{{ $item->user->name ?? 'System' }}</td>
                            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                                <td class="border p-2 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <!-- Tombol Tambah Stok -->
                                        <a href="{{ route('stock-kotor.tambah.form', $item->id) }}"
                                            class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                            + Stok
                                        </a>

                                        <!-- Tombol Sortir -->
                                        <a href="{{ route('stock-kotor.sortir.form', $item->id) }}"
                                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                            Sortir
                                        </a>
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('stock-kotor.destroy', $item->id) }}" method="POST" class="inline-block delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="border p-2 text-center text-gray-500">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $data->links() }}
            </div>
        </div>
    </div>
    @push('js')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-delete');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();

                const form = this.closest('.delete-form');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data stok kotor ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e3342f',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
    </script>
    @endpush

</x-app-layout>
