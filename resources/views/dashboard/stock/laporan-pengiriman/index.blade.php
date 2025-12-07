<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 min-h-screen">
        <x-page-header
            title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />
        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            {{-- Search Form --}}
            <form method="GET" action="{{ route('laporan-pengiriman.index') }}" class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center w-full sm:w-1/2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari No Ball / Varietas / Kelompok..."
                        class="border border-gray-300 rounded-l-md px-3 py-2 w-full text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                    />
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-r-md text-sm">
                        Cari
                    </button>
                </div>
                @if(request('search'))
                    <a href="{{ route('laporan-pengiriman.index') }}" class="text-sm text-gray-500 hover:underline">
                        Reset
                    </a>
                @endif
            </form>
        </div>
        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            {{-- Tabel untuk Desktop / Tablet --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full border border-gray-300 text-sm">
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
                            <th class="border p-2 text-left">Tanggal Pengiriman</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="border p-2">{{ $item->no_ball }}</td>
                                <td  class="border p-2">{{ $item->master_varietas?->jenis_varietas ?? '-' }}</td>
                                <td class="border p-2">{{ $item->master_varietas?->kelompok?->nama ?? '-' }}</td>
                                <td class="border p-2">{{ $item->grade?->kode_grade ?? '-' }}</td>
                                <td class="border p-2 text-right">{{ number_format($item->total_qty, 1, ',', '.') }}</td>
                                <td class="border p-2">{{ $item->satuan?->nama_satuan ?? '-' }}</td>
                                <td class="border p-2 font-mono text-xs text-blue-600 hover:underline">{{ $item->barcode }}</td>
                                <td class="border p-2">{{ ucfirst($item->status) }}</td>
                                <td class="border p-2">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="border p-2 text-center text-gray-500">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Card View untuk Mobile --}}
            <div class="sm:hidden space-y-3">
                @forelse($data as $item)
                    <div class="border rounded-md p-4 shadow-sm hover:shadow-md transition duration-200">
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="font-semibold text-gray-800">{{ $item->no_ball }}</h3>
                            <span class="text-sm text-gray-500">{{ $item->grade->kode_grade }}</span>
                        </div>

                        <div class="text-sm text-gray-700 space-y-1">
                            <p><span class="font-medium">Varietas:</span> {{ $item->master_varietas->jenis_varietas }}</p>
                            <p><span class="font-medium">Kelompok:</span> {{ $item->master_varietas->kelompok->nama }}</p>
                            <p><span class="font-medium">Qty:</span> {{ number_format($item->total_qty, 1, ',', '.') }} {{ $item->satuan->nama_satuan }}</p>
                            <p><span class="font-medium">Barcode:</span>
                                <span class="font-mono text-blue-600 text-xs break-all">{{ $item->barcode }}</span>
                            </p>
                            <p>
                                <span class="font-medium">Status:</span>
                                @if(strtolower($item->status) === 'aktif')
                                    <span class="text-green-600 font-medium">{{ ucfirst($item->status) }}</span>
                                @elseif(strtolower($item->status) === 'nonaktif')
                                    <span class="text-red-500 font-medium">{{ ucfirst($item->status) }}</span>
                                @else
                                    <span class="text-gray-600">{{ ucfirst($item->status) }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 text-sm">Belum ada data</div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $data->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
