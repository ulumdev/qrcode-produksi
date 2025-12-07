<x-app-layout>
<div class="p-4 sm:ml-64 pt-20 h-screen">
    <x-page-header
        title=" LAPORAN PENGIRIMAN"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
            ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
        ]"
    />
    <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <form method="GET" action="{{ route('laporan.sortir','bersih') }}" class="mb-6">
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
                <form method="GET" action="{{ route('laporan.pdf','bersih') }}" class="inline">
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
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Download PDF
                    </button>
                </form>
            </div>
        </div>
        <table class="table-auto w-full border mt-4">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">No Ball</th>
                    <th class="border p-2">Varietas</th>
                    <th class="border p-2">Grade</th>
                    <th class="border p-2">Qty Kotor</th>
                    <th class="border p-2">Qty Bersih</th>
                    <th class="border p-2">Selisih</th>
                    <th class="border p-2">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                @php
                    $selisih = (float) $row->qty / (70 / 100)
                @endphp
                <tr>
                    <td class="border p-2">{{ $row->created_at->format('d-m-Y') }}</td>
                    <td class="border p-2">{{ $row->no_ball ?? '-' }}</td>
                    <td class="border p-2">{{ $row->master_varietas->jenis_varietas }}</td>
                    <td class="border p-2">{{ $row->grade->kode_grade }}</td>
                    <td class="border p-2">{{ number_format($row->qty_awal,1,',','.') }}</td>
                    <td class="border p-2">{{ number_format($row->qty,1,',','.') }}</td>
                    <td class="border p-2">{{ number_format($selisih,1,',','.') }}</td>
                    <td class="border p-2">{{ $row->satuan->nama_satuan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
