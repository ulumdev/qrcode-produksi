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
            <form action="{{ route('stock-kotor.store') }}" method="POST" class="space-y-4">
                @csrf
                 <!-- No ball -->
                <div>
                    <label for="no_ball" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No Ball</label>
                    <input type="text" name="no_ball" id="no_ball" required placeholder="Masukkan Data"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    @error('no_ball') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <!-- Pilih Varietas -->
                <div>
                    <label for="kode_grade" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Varietas</label>
                    <select name="varietas_id" id="varietas_id" required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        <option value="">-- Pilih Varietas --</option>
                        @foreach($varietas as $v)
                            <option value="{{ $v->id }}">{{ $v->jenis_varietas }} ({{ $v->kelompok->nama }})</option>
                        @endforeach
                    </select>
                    @error('varietas_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Qty -->
                <div>
                    <label for="kode_grade" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah</label>
                    <input type="number" step="0.01" name="qty" id="qty" required placeholder="Masukkan Data"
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

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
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
                // Inisialisasi Select2 untuk varietas
                $('#varietas_id').select2({
                    placeholder: "-- Pilih Varietas --",
                    allowClear: true,
                    width: '100%'
                });


                // Inisialisasi Select2 untuk satuan
                $('#satuan_id').select2({
                    placeholder: "-- Pilih Satuan --",
                    allowClear: true,
                    width: '100%'
                });

                // Optional: Reset form jika modal ditutup
                $('form')[0].reset();
                $('#varietas_id').val(null).trigger('change');
                $('#satuan_id').val(null).trigger('change');
            });
        </script>
    @endpush
</x-app-layout>

