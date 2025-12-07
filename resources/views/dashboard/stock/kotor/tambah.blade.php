<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="Tambah Stok Kotor"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Stock Kotor', 'url' => route('stock-kotor.index')],
                ['label' => 'Tambah Stok', 'url' => '#']
            ]"
        />
        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <h2 class="text-xl font-semibold mb-4">Tambah Stok ke Bahan Baku Kotor</h2>

            <div class="card bg-white p-5 mt-4 border rounded-md w-full relative mb-4">
                <h3 class="font-medium">Informasi Bahan Baku</h3>
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <tbody class="border p-4 w-full">
                        <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                            <td width="20%" class="p-4">Varietas</td>
                            <td width="1%">:</td>
                            <td class="font-bold">{{ $stockKotor->master_varietas->jenis_varietas }}</td>
                        </tr>
                        <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                            <td width="20%" class="p-4">Kelompok</td>
                            <td width="1%">:</td>
                            <td class="font-bold">{{ $stockKotor->master_varietas->kelompok->nama }}</td>
                        </tr>
                        <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                            <td width="20%" class="p-4">Stok Saat Ini:</td>
                            <td width="1%">:</td>
                            <td class="font-bold">{{ number_format($stockKotor->qty, 1, ',', '.') }} {{ $stockKotor->satuan->nama_satuan }}</td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <form action="{{ route('stock-kotor.tambah.store', $stockKotor->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="no_ball" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No Ball</label>
                    <input type="text" name="no_ball" id="no_ball" required placeholder="Masukkan Data"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    @error('no_ball') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label for="tambah_qty" class="block text-sm font-medium text-gray-700 mb-1">
                        Jumlah Tambahan Stok *
                    </label>
                    <input type="number"
                           name="tambah_qty"
                           id="tambah_qty"
                           step="0.01"
                           min="0.01"
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Masukkan jumlah stok yang ditambahkan">
                    @error('tambah_qty')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">
                        Keterangan (Opsional)
                    </label>
                    <textarea name="keterangan"
                              id="keterangan"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Catatan tambahan..."></textarea>
                </div>

                <div class="flex justify-end space-x-3 gap-3">
                    <a href="{{ route('stock-kotor.index') }}"
                       class="px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Tambah Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
