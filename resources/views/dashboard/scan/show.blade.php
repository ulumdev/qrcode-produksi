<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
       <x-page-header
            title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />

        <div class="border rounded p-4 bg-white shadow">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <tbody class="border p-4 w-full">
                    <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                        <td width="20%" class="p-4">No. Ball</td>
                        <td width="1%">:</td>
                        <td class="font-bold">{{ $stock->no_ball }}</td>
                    </tr>
                    <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                        <td width="20%" class="p-4">Varietas</td>
                        <td width="1%">:</td>
                        <td class="font-bold">{{ $stock->master_varietas->jenis_varietas }}</td>
                    </tr>
                    <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                        <td width="20%" class="p-4">Grade</td>
                        <td width="1%">:</td>
                        <td class="font-bold">{{ $stock->grade->nama_grade }}</td>
                    </tr>
                    <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                        <td width="20%" class="p-4">Quantity</td>
                        <td width="1%">:</td>
                        <td class="font-bold">{{ $stock->qty }} {{ $stock->satuan->nama_satuan }}</td>
                    </tr>
                    <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white border">
                        <td width="20%" class="p-4">Kode QR</td>
                        <td width="1%">:</td>
                        <td class="font-bold">
                            {{ $stock->barcode }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="mt-6 space-x-2 grid">
            @if(!$hasReceive)
                <div class="flex justify-end">
                    <!-- Penerimaan -->
                    <form action="{{ route('scan.receive',$stock->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded">
                            Penerimaan
                        </button>
                    </form>
                </div>
            @else
                <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
                    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content" data-tabs-active-classes="text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-500 border-purple-600 dark:border-purple-500" data-tabs-inactive-classes="dark:border-transparent text-gray-500 hover:text-gray-600 dark:text-gray-400 border-gray-100 hover:border-gray-300 dark:border-gray-700 dark:hover:text-gray-300" role="tablist">
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="profile-styled-tab" data-tabs-target="#styled-profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Penggunaaan Bahan Baku</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="dashboard-styled-tab" data-tabs-target="#styled-dashboard" type="button" role="tab" aria-controls="dashboard" aria-selected="false">Pengembalian Bahan Baku</button>
                            </li>
                        </ul>
                    </div>
                    <div id="default-styled-tab-content">
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-profile" role="tabpanel" aria-labelledby="profile-tab">
                            <!-- Penggunaan -->
                            <form action="{{ route('scan.use',$stock->id) }}" method="POST" class="inline">
                                @csrf
                                 <div class="mb-5">
                                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">QTY</label>
                                    <input type="number" step="0.01" name="qty" placeholder="Masukkan Data" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="name@flowbite.com" required />
                                </div>

                                <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded">
                                    Gunakan
                                </button>
                            </form>
                        </div>
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
                            <!-- Pengembalian -->
                            <form action="{{ route('scan.return',$stock->id) }}" method="POST" class="inline">
                                @csrf
                                <div class="mb-5">
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Grade Tujuan</label>
                                    <select name="grade_id" required
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500
                                            focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600
                                            dark:placeholder-gray-400 dark:text-white">
                                        @foreach(\App\Models\Master\MasterGrade::all() as $grade)
                                            <option value="{{ $grade->id }}">{{ $grade->nama_grade }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-5">
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">QTY</label>
                                    <input type="number" step="0.01" name="qty" placeholder="Masukkan Data"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500
                                                focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600
                                                dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500
                                                dark:focus:border-blue-500" required />
                                </div>

                                <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded">
                                    Kembalikan
                                </button>
                            </form>
                        </div>

                    </div>
                </div>


            @endif
        </div>
    </div>
</x-app-layout>
