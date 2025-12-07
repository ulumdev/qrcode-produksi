<x-app-layout>
<div class="p-4 sm:ml-64 pt-20 h-screen">
    <x-page-header
        title="Laporan Stock Movement"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Laporan', 'url' => '#'],
            ['label' => 'Stock', 'url' => '#']
        ]"
    />

    <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('laporan.movement') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Varietas</label>
                    <select name="varietas_id" id="varietas_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        <option value="">Semua Varietas</option>
                        @foreach($varietasList as $varietas)
                            <option value="{{ $varietas->id }}"
                                    {{ request('varietas_id') == $varietas->id ? 'selected' : '' }}>
                                {{ $varietas->jenis_varietas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kelompok</label>
                    <select name="kelompok_id" id="kelompok_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        <option value="">Semua Kelompok</option>
                        @foreach($kelompokList as $kelompok)
                            <option value="{{ $kelompok->id }}"
                                    {{ request('kelompok_id') == $kelompok->id ? 'selected' : '' }}>
                                {{ $kelompok->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md w-full">
                        Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- Download Button -->
        <div class="mb-4">
            <form method="GET" action="{{ route('laporan.movement.pdf') }}" class="inline">
                @csrf
                @if(request('start_date'))
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                @endif
                @if(request('end_date'))
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                @endif
                @if(request('varietas_id'))
                    <input type="hidden" name="varietas_id" value="{{ request('varietas_id') }}">
                @endif
                  @if(request('kelompok_id'))
                    <input type="hidden" name="kelompok_id" value="{{ request('kelompok_id') }}">
                @endif
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Download PDF
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="table-auto w-full border mt-4">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2">No Ball</th>
                        <th class="border p-2">Varietas</th>
                        <th class="border p-2">Grade</th>
                        <th class="border p-2">Total Stock</th>
                        <th class="border p-2">IN</th>
                        <th class="border p-2">OUT</th>
                        <th class="border p-2">SUSUT</th>
                        <th class="border p-2">Return IN</th>
                        <th class="border p-2">Return OUT</th>
                        <th class="border p-2">Sisa Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-2">{{ $row->no_ball ?? '-' }}</td>
                        <td class="border p-2">{{ $row->master_varietas->jenis_varietas ?? $row->jenis_varietas }}</td>
                        <td class="border p-2">{{ $row->grade->nama_grade ?? '-' }}</td>
                        <td class="border p-2 text-right">{{ number_format($row->total, 1, ',', '.') }}</td>
                        <td class="border p-2 text-right">{{ number_format($row->in, 1, ',', '.') }}</td>
                        <td class="border p-2 text-right">{{ number_format($row->out, 1, ',', '.') }}</td>
                        <td class="border p-2 text-right">{{ number_format($row->susut, 1, ',', '.') }}</td>
                        <td class="border p-2 text-right">{{ number_format($row->return_in, 1, ',', '.') }}</td>
                        <td class="border p-2 text-right">{{ number_format($row->return_out, 1, ',', '.') }}</td>
                        <td class="border p-2 text-right font-semibold
                            {{ $row->sisa_stock > 0 ? 'text-green-600' : ($row->sisa_stock < 0 ? 'text-red-600' : 'text-gray-600') }}">
                            {{ number_format($row->sisa_stock, 1, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="border p-4 text-center text-gray-500">
                            Tidak ada data stock untuk periode yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
