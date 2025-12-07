<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="Kirim Stok"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => 'Stock Bersih', 'url' => route('stock-bersih.index')],
                ['label' => 'Sortir', 'url' => '#']
            ]"
        />

        <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
            <form id="sortir-form" action="{{ route('stock-bersih.sortir.store', $kotor->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <h2 class="text-lg font-semibold mb-2">
                        Sortir Stok Kotor: {{ $kotor->varietas }} <br>
                        <small class="text-gray-500">No Ball: {{ $kotor->no_ball }}</small>
                    </h2>
                </div>
                <hr class="my-3">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    {{-- Qty Awal --}}
                    <div>
                        <label class="block font-semibold">Qty Awal</label>
                        <input type="number" id="qty_awal" name="qty_awal" step="0.01"
                            placeholder="Masukkan qty awal sortir"
                            value="{{ $kotor->qty  }}"
                            required
                            class="block w-full border border-gray-300 rounded-md p-2">
                        <small class="text-gray-500 text-sm">
                            Stok tersedia: {{ $kotor->qty }}
                        </small>
                    </div>

                    {{-- Qty Bersih --}}
                    <div>
                        <label class="block font-semibold">Qty Bersih</label>
                        <input type="number" id="qty_bersih" name="qty_bersih" step="0.01" placeholder="Masukkan qty hasil sortir"
                            required class="block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    {{-- Susut --}}
                    <div>
                        <label class="block font-semibold">Susut</label>
                        <input type="number" id="qty_susut" name="qty_susut" step="0.01" readonly
                            class="block w-full border border-gray-300 rounded-md p-2 bg-gray-100">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block font-semibold">Pilih Grade</label>
                    <select name="grade_id" required class="block w-full border border-gray-300 rounded-md p-2">
                        <option value="">-- Pilih Grade --</option>
                        @foreach($grades as $g)
                            <option value="{{ $g->id }}">{{ $g->kode_grade }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <label class="block font-semibold">No Ball Baru</label>
                    <input type="text" name="no_ball" required placeholder="Masukkan No Ball Baru"
                        class="block w-full border border-gray-300 rounded-md p-2">
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Proses Kirim</button>
                </div>
            </form>
        </div>
    </div>

    @push('js')
    <script>
        const qtyAwalInput = document.getElementById('qty_awal');
        const qtyBersihInput = document.getElementById('qty_bersih');
        const qtySusutInput = document.getElementById('qty_susut');

        qtyBersihInput.addEventListener('input', () => {
            const awal = parseFloat(qtyAwalInput.value) || 0;
            const bersih = parseFloat(qtyBersihInput.value) || 0;
            const susut = awal - bersih;
            qtySusutInput.value = susut.toFixed(2);
        });

        document.getElementById('sortir-form').addEventListener('submit', (e) => {
            const awal = parseFloat(qtyAwalInput.value) || 0;
            const bersih = parseFloat(qtyBersihInput.value) || 0;
            if (bersih > awal) {
                e.preventDefault();
                alert('Qty bersih tidak boleh melebihi qty awal!');
            }
        });
    </script>
    @endpush
</x-app-layout>
