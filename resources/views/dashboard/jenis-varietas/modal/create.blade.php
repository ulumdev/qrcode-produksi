<!-- Drawer untuk Create/Edit -->
<div id="jenis-varietas-drawer" class="fixed top-0 right-0 z-50 border h-screen p-4 overflow-y-auto transition-transform translate-x-full bg-white w-80 dark:bg-gray-800 borderw" tabindex="-1" aria-labelledby="drawer-right-label">
    <h5 id="drawer-title" class="inline-flex items-center mb-6 text-base font-semibold text-gray-500 uppercase dark:text-gray-400">Tambah Jenis Varietas</h5>
    <button type="button" id="close-drawer" class="text-gray-400 bg-transparent border hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 absolute top-2.5 end-2.5 inline-flex items-center justify-center dark:hover:bg-gray-600 dark:hover:text-white" >
        <svg class="w-5 h-5 text-gray-600 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
        </svg>

        <span class="sr-only">Close menu</span>
    </button>
    <hr>
    <form id="jenis-varietas-form" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" id="edit-id" name="id">

        <div class="mb-4">
            <label for="kode_jenis_varietas" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kode Jenis Varietas</label>
            <input type="text" placeholder="Masukkan Data" id="kode_jenis_varietas" name="kode_jenis_varietas" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
            <span id="error-kode_jenis_varietas" class="text-red-500 text-xs mt-1"></span>
        </div>

        <div class="mb-6">
            <label for="jenis_varietas" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Jenis Varietas</label>
            <input type="text" placeholder="Masukkan Data" id="jenis_varietas" name="jenis_varietas" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
            <span id="error-jenis_varietas" class="text-red-500 text-xs mt-1"></span>
        </div>

        <div class="mb-4">
            <label for="kelompok_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kelompok</label>
            <select id="kelompok_id" name="kelompok_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500
                    focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600
                    dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                required>
                <option value="">-- Pilih Kelompok --</option>
                @foreach(\App\Models\Master\Kelompok::where('is_active',1)->get() as $kelompok)
                    <option value="{{ $kelompok->id }}">{{ $kelompok->nama }}</option>
                @endforeach
            </select>
            <span id="error-kelompok_id" class="text-red-500 text-xs mt-1"></span>
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" id="cancel-button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Batal</button>
            <div>
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Simpan</button>
            </div>
        </div>
    </form>
</div>
