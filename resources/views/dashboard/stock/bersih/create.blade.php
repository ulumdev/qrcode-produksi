<x-app-layout>
    @push('css')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .select2-container--default .select2-selection--single {
                border-radius: 0.35rem !important;
                border: 1px solid #d1d3e2;
                height: calc(1.95rem + 10px);
                background: #fff;
            }

            .select2-container--default .select2-selection--single:hover,
            .select2-container--default .select2-selection--single:focus,
            .select2-container--default .select2-selection--single.active {
                box-shadow: none;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 40px;

            }

            .select2-container--default .select2-selection--multiple {
                border-color: #eaeaea;
                border-radius: 0;
            }

            .select2-dropdown {
                border-radius: 0;
            }

            .select2-container--default .select2-results__option--highlighted[aria-selected] {
                background-color: #3838eb;
            }

            .select2-container--default.select2-container--focus .select2-selection--multiple {
                border-color: #eaeaea;
                background: #fff;

            }
            .select2-container--default .select2-selection--single .select2-selection__arrow{
                top: 5px;
            }
        </style>
    @endpush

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
                <form action="{{ route('stock-bersih.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- No Ball -->
                    <div>
                        <label for="no_ball" class="block text-sm font-medium text-gray-700">No Ball</label>
                        <input type="text" placeholder="Masukkan Data" name="no_ball" id="no_ball" required
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('no_ball') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Varietas -->
                    <div>
                        <label for="varietas_id" class="block text-sm font-medium text-gray-700">Varietas</label>
                        <select name="varietas_id" id="varietas_id" required
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            <option value="">-- Pilih Varietas --</option>
                            @foreach($varietas as $v)
                                <option value="{{ $v->id }}">{{ $v->jenis_varietas }}</option>
                            @endforeach
                        </select>
                        @error('varietas_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Grade -->
                    <div>
                        <label for="grade_id" class="block text-sm font-medium text-gray-700">Grade</label>
                        <select name="grade_id" id="grade_id" required
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            <option value="">-- Pilih Grade --</option>
                            @foreach($grade as $g)
                                <option value="{{ $g->id }}">{{ $g->kode_grade }}</option>
                            @endforeach
                        </select>
                        @error('grade_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Qty -->
                    <div>
                        <label for="qty" class="block text-sm font-medium text-gray-700">Jumlah</label>
                        <input type="number" placeholder="Masukkan Data" step="0.01" name="qty" id="qty" required
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('qty') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label for="satuan_id" class="block text-sm font-medium text-gray-700">Satuan</label>
                        <select name="satuan_id" id="satuan_id" required
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach($satuan as $s)
                                <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                        @error('satuan_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Dari Stok Kotor -->
                    <div>
                        <label for="from_kotor_id" class="block text-sm font-medium text-gray-700">Asal Stok Kotor</label>
                        <select name="from_kotor_id" id="from_kotor_id"
                            class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                            <option value="">-- (Opsional) Pilih Stok Kotor --</option>
                            @foreach($kotor as $k)
                                <option value="{{ $k->id }}">
                                    {{ $k->master_varietas->jenis_varietas }} - {{ $k->qty }} {{ $k->satuan->nama_satuan }}
                                </option>
                            @endforeach
                        </select>
                        @error('from_kotor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
    </div>
     @push('js')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                // Inisialisasi Select2
                $('#varietas_id, #kelompok_id').select2({
                    allowClear: true,
                    width: '100%'
                });

                // Event saat varietas berubah
                $('#varietas_id').on('change', function() {
                    const varietasId = $(this).val();
                    const kelompokSelect = $('#kelompok_id');

                    // Reset kelompok dulu
                    kelompokSelect.val('').trigger('change');

                    if (varietasId) {
                        $.ajax({
                            url: `/api/kelompok-by-varietas/${varietasId}`,
                            type: 'GET',
                            success: function(response) {
                                if (response.id) {
                                    // Pilih otomatis kelompok yang sesuai
                                    kelompokSelect.val(response.id).trigger('change');
                                }
                            },
                            error: function() {
                                console.error('Gagal mengambil data kelompok.');
                            }
                        });
                    }
                });
            });
            </script>
    @endpush
</x-app-layout>

