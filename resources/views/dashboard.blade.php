<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 min-h-screen">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <!-- Grid utama -->
        <div class="grid grid-cols-1 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-6">

            <!-- Kiri: Card Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 col-span-2">
                @php
                    $cards = [
                        [
                            'color' => '#2a9d8f',
                            'value' => $leafMasuk->sum(),
                            'label' => 'Bahan Baku Kotor Masuk',
                            'icon' => '<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5v14m8-7h-2m0 0h-2m2 0v2m0-2v-2M3 11h6m-6 4h6m11 4H4c-.55228 0-1-.4477-1-1V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v12c0 .5523-.4477 1-1 1Z"/>'
                        ],
                        [
                            'color' => '#2a9d8f',
                            'value' => $sortasi->sum(),
                            'label' => 'Bahan Baku Sortasi',
                            'icon' => '<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5v14m8-7h-2m0 0h-2m2 0v2m0-2v-2M3 11h6m-6 4h6m11 4H4c-.55228 0-1-.4477-1-1V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v12c0 .5523-.4477 1-1 1Z"/>'
                        ],
                        [
                            'color' => '#e63946',
                            'value' => $penerimaanProduksi->sum(),
                            'label' => 'Penerimaan Produksi',
                            'icon' => '<path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>'
                        ],
                        [
                            'color' => '#6a994e',
                            'value' => $penggunaan->sum(),
                            'label' => 'Penggunaan Produksi',
                            'icon' => '<path fill="currentColor" fill-rule="evenodd" d="M3.94343 4.87524C4.00931 3.82117 4.88341 3 5.93953 3h9.12107c1.0562 0 1.9303.82117 1.9961 1.87524L17.0645 5h2.9356c.5523 0 1 .44772 1 1v3.85927c0 1.67173-.8355 3.23293-2.2265 4.16023l-1.0995.733L17.752 16H3.24813l.6953-11.12476ZM17.5298 12.445l.1344-.0896c.8346-.5564 1.3359-1.4931 1.3359-2.49613V7h-1.8106l.3403 5.445ZM10 7c0-.55228-.44772-1-1-1s-1 .44772-1 1v7c0 .5523.44772 1 1 1s1-.4477 1-1V7Zm3 0c0-.55228-.4477-1-1-1s-1 .44772-1 1v7c0 .5523.4477 1 1 1s1-.4477 1-1V7Z" clip-rule="evenodd"/>'
                        ],
                    ];

                    // Tambahkan perhitungan satuan bahan baku sortasi
                    // Contoh format (silakan sesuaikan dengan hasil query kamu)
                    $sortasiBySatuan = $sortasiBySatuan;
                @endphp

                @foreach($cards as $card)
                    <div class="p-6 bg-white shadow-sm rounded border">
                        <div class="flex items-center gap-5">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center"
                                    style="background-color: {{ $card['color'] }}20;">
                                    <svg class="w-8 h-8 sm:w-10 sm:h-10"
                                        style="color: {{ $card['color'] }}" fill="none"
                                        viewBox="0 0 24 24">
                                        {!! $card['icon'] !!}
                                    </svg>
                                </div>
                            </div>

                            <div>
                                <h1 class="text-theme-text text-5xl sm:text-7xl font-bold tracking-tighter">
                                    {{ number_format($card['value']) }}
                                </h1>
                                <p class="text-gray-500 text-sm sm:text-md tracking-tight">{{ $card['label'] }}</p>
                            </div>
                        </div>
                        <hr>
                        {{-- Tambahan khusus untuk Bahan Baku Sortasi --}}
                        @if ($card['label'] == 'Bahan Baku Sortasi')
                            <div class="mt-4">
                                <p class="font-semibold mb-2 text-gray-700">Total Berdasarkan Satuan :</p>

                                <ul class="text-sm text-gray-600 space-y-1">
                                    @foreach($sortasiBySatuan as $satuan => $total)
                                        <li class="flex justify-between border-b py-1">
                                            <span>{{ $satuan }}</span>
                                            <span class="font-semibold">{{ number_format($total) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>


            <!-- Kanan: Pie Chart -->
            <div class="col-span-1 lg:col-span-1 xl:col-span-2">
                <div class="p-6 bg-white shadow-sm rounded border flex flex-col h-full">
                    <h2 class="text-lg font-semibold mb-4 text-center lg:text-left">
                        Statistik Bahan Baku Kotor Masuk & Bersih
                    </h2>
                    <div class="flex justify-center items-center">
                        <canvas id="chartLeaf" class="max-w-full sm:max-w-[450px] max-h-[450px]"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart bawah -->
        <div class="grid grid-cols-1 gap-6">
            <div class="bg-white p-6 shadow-sm rounded border">
                <h3 class="text-lg font-semibold mb-4">Trend Output Produksi</h3>
                <canvas id="chartPenerimaan"></canvas>
            </div>
        </div>
    </div>

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const months = @json($months);

            // Pie chart
            new Chart(document.getElementById('chartLeaf'), {
                type: 'pie',
                data: {
                    labels: ['Kotor Masuk', 'Sortasi'],
                    datasets: [{
                        data: [{{ $leafMasuk->sum() }}, {{ $sortasi->sum() }}],
                        backgroundColor: ['rgba(165, 42, 42, 0.6)', '#264653'],
                        borderColor: ['brown', 'gray'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // Line chart
            new Chart(document.getElementById('chartPenerimaan'), {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Penerimaan Produksi',
                            data: months.map((m,i) => @json($penerimaanProduksi)[i+1] ?? 0),
                            borderColor: 'blue',
                            fill: false
                        },
                        {
                            label: 'Penggunaan Produksi',
                            data: months.map((m,i) => @json($penggunaan)[i+1] ?? 0),
                            borderColor: 'red',
                            fill: false
                        },
                        {
                            label: 'Pengembalian Produksi',
                            data: months.map((m,i) => @json($pengembalian)[i+1] ?? 0),
                            borderColor: 'orange',
                            fill: false
                        }
                    ]
                }
            });
        </script>
    @endpush
</x-app-layout>
