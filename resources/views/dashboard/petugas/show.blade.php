<x-app-layout>
    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <section class="p-5 overflow-y-auto mt-5">

            <x-page-header
                 title="{{ ucfirst(str_replace('-', ' ', Request::segment(2))) }}"
                 :breadcrumbs="[
                     ['label' => 'Dashboard', 'url' => route('dashboard')],
                     ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                     ['label' => ucfirst(request()->segment(2) ?? 'Detail'), 'url' => '#']
                 ]"
             />
            <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
                <div class="flex items-start content-start gap-4">
                    <div class="col-span-1 w-full">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <tbody class="border p-4 w-full">
                                <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <td width="20%" class="p-4">Nama Petugas</td>
                                    <td width="1%">:</td>
                                    <td class="font-bold">{{ ucwords($petugas->name) }}</td>
                                </tr>
                                <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <td width="20%" class="p-4">Email Petugas</td>
                                    <td width="1%">:</td>
                                    <td class="font-bold">{{ $petugas->email }}</td>
                                </tr>
                                <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <td width="20%" class="p-4">Status Petugas</td>
                                    <td width="1%">:</td>
                                    <td class="font-bold">
                                        <span class="cursor-pointer bg-{{ $petugas->status == 'aktif' ? 'green' : 'red' }}-100 text-{{ $petugas->status == 'aktif' ? 'green' : 'red' }}-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-{{ $petugas->status == 'aktif' ? 'green' : 'red' }}-900 dark:text-{{ $petugas->status == 'aktif' ? 'green' : 'red' }}-300">{{ ucwords($petugas->status) }}</span>

                                    </td>
                                </tr>
                                <tr class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <td width="20%" class="p-4">Tanggal Dibuat : </td>
                                    <td width="1%">:</td>
                                    <td class="font-bold">
                                        {{ \Carbon\Carbon::parse($petugas->created_at)->translatedFormat('d F Y H:i:s') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
