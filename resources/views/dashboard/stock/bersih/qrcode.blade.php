<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <div class="border max-w-xl mx-auto bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-xl font-semibold mb-4">QR Code Bahan Baku</h2>

            {{-- <div class="mb-4">
                <img src="{{ $path }}" alt="QR {{ $data->barcode }}" class="mx-auto w-48 h-48">
            </div> --}}

            <div class="text-left mb-4 space-y-1">
                <p><strong>No Ball:</strong> {{ $data->no_ball }}</p>
                <p><strong>Varietas:</strong> {{ $data->master_varietas->jenis_varietas }}</p>
                <p><strong>Grade:</strong> {{ $data->grade->kode_grade }}</p>
                <p><strong>Qty:</strong> {{ number_format($data->qty,1,',','.') }} {{ $data->satuan->nama_satuan }}</p>
                <p><strong>Tanggal Generate:</strong> {{ $data->created_at->format('d-m-Y H:i') }}</p>
            </div>
            <hr>
            <div class="flex justify-center space-x-4 mt-4">
                <button onclick="openModal()"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Download QR
                </button>
                <a href="{{ route('stock-bersih.index') }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                   Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div id="modal-download" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h3 class="text-lg font-semibold mb-4 text-center">Download QR - Pilih Grade & Qty</h3>

            <form id="form-download"
                    method="POST"
                    action="{{ route('stock-bersih.download-qr.direct', $data->id) }}"
                    target="_blank">
                @csrf
                <div class="mb-3 text-left">
                    <label for="grade_id" class="block mb-1 font-medium">Grade</label>
                    <select id="grade_id" name="grade_id" class="w-full border rounded px-2 py-1">
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}">{{ $grade->kode_grade }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3 text-left">
                    <label for="qty" class="block mb-1 font-medium">Qty Dikirim</label>
                    <input type="number" step="0.01" min="0.01" max="{{ $data->qty }}"
                           name="qty" id="qty"
                           class="w-full border rounded px-2 py-1" required>
                    <p class="text-xs text-gray-500 mt-1">Maks: {{ number_format($data->qty, 2, ',', '.') }} {{ $data->satuan->nama_satuan }}</p>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-500 text-white rounded">Batal</button>
                    <button type="submit" id="btn-download"
                            class="px-4 py-2 bg-green-600 text-white rounded">
                        Proses & Download
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('js')
        <script>
            function openModal() {
                document.getElementById('modal-download').classList.remove('hidden');
            }

            function closeModal() {
                document.getElementById('modal-download').classList.add('hidden');
            }

            // Saat tombol download ditekan
            document.getElementById('form-download').addEventListener('submit', function() {
                // Tutup modal
                closeModal();

                // Tunggu 2 detik untuk memastikan download mulai, lalu redirect
                setTimeout(function() {
                    window.location.href = "{{ route('stock-bersih.index') }}";
                }, 2000);
            });
        </script>
    @endpush
</x-app-layout>
