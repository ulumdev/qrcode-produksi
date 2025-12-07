<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="{{ ucwords(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />
       <div class="flex justify-between mb-4 mt-3">
            <!-- 🔍 Form Pencarian -->
            <form method="GET" action="{{ route('stock-bersih.sortasi') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari No Ball atau Varietas..."
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 w-64">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('stock-bersih.sortasi') }}" class="text-red-500 hover:underline text-sm">
                        Reset
                    </a>
                @endif
            </form>

            <!-- Tombol Tambah -->
            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                <a href="{{ route('stock-bersih.create') }}"
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    + Tambah Stok Sortasi
                </a>
            @endif
        </div>
        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <table class="w-full border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">No Ball</th>
                        <th class="border p-2 text-left">Varietas</th>
                        <th class="border p-2 text-left">Kelompok</th>
                        <th class="border p-2 text-left">Grade</th>
                        <th class="border p-2 text-right">Qty</th>
                        <th class="border p-2 text-left">Satuan</th>
                        @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                        <th class="border p-2 text-left">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2">{{ $item->no_ball }}</td>
                            <td class="border p-2">{{ $item->master_varietas->jenis_varietas }}</td>
                            <td class="border p-2">{{ $item->master_varietas->kelompok->nama }}</td>
                            <td class="border p-2">{{ $item->grade->kode_grade }}</td>
                            <td class="border p-2 text-right">{{ number_format($item->total_qty,1,',','.') }}</td>
                            <td class="border p-2"><span class="badge">{{ $item->satuan->nama_satuan }}</span></td>
                            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                                <td class="border p-2 font-mono text-xs text-blue-600 hover:underline flex gap-2">
                                    <div class="align-items-center mt-3">
                                        <!-- Tombol Tambah Stok -->
                                        <a href="{{ route('stock-bersih.tambah.form', $item->id) }}"
                                            class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"">
                                            + Stok
                                        </a>
                                    </div>
                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('stock-bersih.destroy', $item->id) }}" method="POST" class="inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                    <div class="align-items-center mt-3">
                                        <!-- Tombol Tambah Stok -->
                                        <a href="{{ route('stock-bersih.sortir.form', $item->id) }}"
                                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                            + Kirim Stock
                                        </a>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="border p-2 text-center text-gray-500">Belum ada data</td>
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
