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
        <div class="flex justify-end mb-4 mt-4">
            {{-- <a href="{{ route('stock-bersih.createstock') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Tambah Stok Bersih
            </a> --}}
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
                        <th class="border p-2 text-left">Barcode</th>
                        <th class="border p-2 text-left">Status</th>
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
                            <td class="border p-2 text-right">{{ number_format($item->qty,1,',','.') }}</td>
                            <td class="border p-2">{{ $item->satuan->nama_satuan }}</td>
                            <td class="border p-2 font-mono text-xs text-blue-600 hover:underline"><a href="{{ route('stock-bersih.qrcode',$item->id) }}">{{ $item->barcode }}</a></td>
                            <td class="border p-2"><span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-yellow-900 dark:text-yellow-300">{{ ucfirst($item->status) }}</span></td>
                            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('admin-gudang'))
                                <td class="border p-2">
                                    <!-- Tombol Tambah Stok -->
                                    <a href="{{ route('stock-bersih.tambah-bersih.form', $item->id) }}"
                                        class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"">
                                        + Stok
                                    </a>
                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('stock-bersih.destroy', $item->id) }}" method="POST" class="inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 btn-delete">
                                            Hapus
                                        </button>
                                    </form>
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
