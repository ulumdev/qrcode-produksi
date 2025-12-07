<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen flex flex-col items-center justify-center text-center">
        <h1 class="text-2xl font-bold text-green-600 mb-4">✅ Sortir Berhasil!</h1>

        <div class="bg-white shadow p-6 rounded-md border w-96">
            <p class="text-gray-600 mb-2">QR Code untuk hasil sortir telah dibuat:</p>

            <img src="{{ $filePath }}" alt="QR Code" class="mx-auto mb-4 w-48 h-48 border">

            <a href="{{ $filePath }}" download class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700">
                ⬇️ Download QR Code
            </a>
        </div>

        <script>
            // Auto download QR Code setelah 1 detik
            setTimeout(() => {
                const link = document.createElement('a');
                link.href = "{{ $filePath }}";
                link.download = '';
                link.click();
            }, 1000);

            // Setelah 3 detik, redirect ke halaman index
            setTimeout(() => {
                window.location.href = "{{ route('stock-bersih.sortasi') }}";
            }, 3000);
        </script>
    </div>
</x-app-layout>
