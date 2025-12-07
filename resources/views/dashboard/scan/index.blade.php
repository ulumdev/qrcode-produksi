<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <div class="p-6">
            <x-page-header
                title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
                :breadcrumbs="[
                    ['label' => 'Dashboard', 'url' => route('dashboard')],
                    ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                    ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
                ]"
            />
            <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
                <!-- Tempat kamera -->
                <div id="reader" class="w-full md:w-1/2 mx-auto border rounded mb-4"></div>

                <!-- Upload gambar QR -->
                <div class="mt-6 text-center">
                    <label class="block mb-2 font-medium">Atau Upload Gambar QR</label>
                    <input type="file" id="qrFile" accept="image/*"
                           class="border p-2 rounded w-full md:w-1/2 mx-auto">
                </div>

                <!-- Hidden form -->
                <form id="scanForm" action="{{ route('scan.find') }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="barcode" id="barcode">
                </form>

                <div class="mt-6 text-center">
                    <button id="switchCamera" type="button"
                            class="px-4 py-2 bg-blue-600 text-white rounded">
                        Ganti Kamera
                    </button>
                    <p class="text-gray-600 mt-2">Arahkan kamera HP atau upload gambar QR</p>
                </div>
            </div>
        </div>
    </div>

@push('js')
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://cdn.jsdelivr.net/npm/jsqr/dist/jsQR.js"></script>
<script>
    let currentCameraId = null;
    let html5QrCode;

    function startScanner(cameraId) {
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                initScanner(cameraId);
            });
        } else {
            initScanner(cameraId);
        }
    }

    function initScanner(cameraId) {
        html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
            cameraId,
            { fps: 10, qrbox: { width: 250, height: 250 } },
            onScanSuccess,
            onScanError
        );
    }

    function onScanSuccess(decodedText) {
        document.getElementById('barcode').value = decodedText;
        document.getElementById('scanForm').submit();
    }

    function onScanError(errorMessage) {
        // bisa diabaikan
    }

    // Ambil daftar kamera
    Html5Qrcode.getCameras().then(devices => {
        if (devices.length) {
            currentCameraId = devices[0].id;
            startScanner(currentCameraId);

            document.getElementById('switchCamera').addEventListener('click', () => {
                const idx = devices.findIndex(d => d.id === currentCameraId);
                const nextIdx = (idx + 1) % devices.length;
                currentCameraId = devices[nextIdx].id;
                startScanner(currentCameraId);
            });
        }
    });

    // === Upload QR dari file ===
    document.getElementById('qrFile').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function() {
            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);

                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const code = jsQR(imageData.data, canvas.width, canvas.height);

                if (code) {
                    document.getElementById('barcode').value = code.data;
                    document.getElementById('scanForm').submit();
                } else {
                    alert("QR Code tidak terbaca dari gambar.");
                }
            };
            img.src = reader.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
</x-app-layout>
