<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="{{ ucfirst(str_replace('-', ' ', Request::segment(4))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />

        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <form id="sortir-form" action="{{ route('stock-kotor.sortir.store', $kotor->id) }}" method="POST">
                @csrf

                <div class="mb-3 flex justify-between items-center">
                    <h2>
                        Sortir Stok Kotor: <b>{{ $kotor->varietas }}</b>
                        (Qty: <span id="stok-awal">{{ $kotor->qty }}</span>)
                    </h2>
                    <p class="text-md text-red-600 font-bold">
                        Sisa Qty: <span id="sisa-qty">{{ $kotor->qty }}</span>
                    </p>
                </div>
                <hr>

                <div id="sortir-rows" class="mt-4">
                    <div class="flex flex-wrap gap-2 mb-3 items-center">
                        {{-- No Ball --}}
                        <input type="text" name="hasil[0][no_ball]" id="hasil[0][no_ball]" required
                            placeholder="Masukkan No Ball"
                            class="w-1/4 border border-gray-300 rounded-md p-2" />

                        {{-- Varietas --}}
                        <select name="hasil[0][varietas_id]" class="varietas-select w-1/4 border border-gray-300 rounded-md p-2">
                            <option value="">-- Pilih Varietas --</option>
                            @foreach($varietas as $v)
                                <option value="{{ $v->id }}">
                                    {{ $v->jenis_varietas }} ({{ $v->kelompok->nama_kelompok ?? '-' }})
                                </option>
                            @endforeach
                        </select>

                        {{-- Satuan --}}
                        <select name="hasil[0][satuan_id]" class="satuan-select w-1/6 border border-gray-300 rounded-md p-2">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach($satuan as $s)
                                <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>

                        {{-- Grade --}}
                        <select name="hasil[0][grade_id]" class="w-1/6 border border-gray-300 rounded-md p-2">
                            <option value="">-- Pilih Grade --</option>
                            @foreach($grades as $g)
                                <option value="{{ $g->id }}">{{ $g->kode_grade }}</option>
                            @endforeach
                        </select>

                        {{-- Qty --}}
                        <input type="number" step="0.01" name="hasil[0][qty]" placeholder="Qty"
                            class="qty-input w-1/6 border border-gray-300 rounded-md p-2" />
                    </div>
                    <div class="my-3">
                        <hr class="border-t h-px border-gray-800 my-4" />

                    </div>
                </div>

                <hr>

                <div class="flex justify-end mt-4 gap-3">
                    <button type="button" class="bg-green-600 text-white px-4 py-2 rounded" onclick="addRow()">+ Tambah Grade</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Proses Sortir</button>
                </div>
            </form>
        </div>
    </div>

    @push('js')
    {{-- Load Select2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        let rowIndex = 1;
        let stokAwal = parseFloat(document.getElementById('stok-awal').innerText);

        // Fungsi menambah baris baru
        function addRow() {
            const container = document.getElementById('sortir-rows');
            const html = `
                <div class="flex flex-wrap gap-2 mb-3 items-center">
                    <input type="text" name="hasil[${rowIndex}][no_ball]" required placeholder="Masukkan No Ball"
                        class="w-1/4 border border-gray-300 rounded-md p-2" />

                    <select name="hasil[${rowIndex}][varietas_id]" class="varietas-select w-1/4 border border-gray-300 rounded-md p-2">
                        <option value="">-- Pilih Varietas --</option>
                        @foreach($varietas as $v)
                            <option value="{{ $v->id }}">{{ $v->jenis_varietas }} ({{ $v->kelompok->nama_kelompok ?? '-' }})</option>
                        @endforeach
                    </select>

                    <select name="hasil[${rowIndex}][satuan_id]" class="satuan-select w-1/6 border border-gray-300 rounded-md p-2">
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($satuan as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                        @endforeach
                    </select>

                    <select name="hasil[${rowIndex}][grade_id]" class="w-1/6 border border-gray-300 rounded-md p-2">
                        <option value="">-- Pilih Grade --</option>
                        @foreach($grades as $g)
                            <option value="{{ $g->id }}">{{ $g->kode_grade }}</option>
                        @endforeach
                    </select>

                    <input type="number" step="0.01" name="hasil[${rowIndex}][qty]" placeholder="Qty"
                        class="qty-input w-1/6 border border-gray-300 rounded-md p-2" />
                </div>
                 <div class="my-3">
                    <hr class="border-t h-px border-gray-800 my-4" />

                </div>
                `
                ;


            container.insertAdjacentHTML('beforeend', html);
            rowIndex++;
            bindQtyEvents();
            initSelect2();
        }

        // Hitung sisa qty
        function hitungSisa() {
            let total = 0;
            document.querySelectorAll('.qty-input').forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            const sisa = stokAwal - total;
            document.getElementById('sisa-qty').innerText = sisa.toFixed(2);
            if (sisa < 0) {
                alert("Total qty sortir melebihi stok kotor!");
            }
        }

        // Binding event ke input qty
        function bindQtyEvents() {
            document.querySelectorAll('.qty-input').forEach(input => {
                input.removeEventListener('input', hitungSisa);
                input.addEventListener('input', hitungSisa);
            });
        }

        // Inisialisasi Select2
        function initSelect2() {
            $('.varietas-select').select2({ width: '100%', placeholder: "Pilih Varietas" });
            $('.satuan-select').select2({ width: '100%', placeholder: "Pilih Satuan" });
        }

        // Event awal
        bindQtyEvents();
        initSelect2();

        // Prevent submit jika qty melebihi stok
        document.getElementById('sortir-form').addEventListener('submit', function(e) {
            let sisa = parseFloat(document.getElementById('sisa-qty').innerText);
            if (sisa < 0) {
                e.preventDefault();
                alert("Tidak bisa submit! Total qty hasil sortir melebihi stok kotor.");
            }
        });
    </script>
    @endpush
</x-app-layout>
