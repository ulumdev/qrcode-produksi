<x-app-layout>
    @push('js')
    <script>
        const passwordToggle = document.querySelector('.js-password-toggle')

            passwordToggle.addEventListener('change', function() {
            const password = document.querySelector('.js-password'),
                passwordLabel = document.querySelector('.js-password-label')

            if (password.type === 'password') {
                password.type = 'text'
                passwordLabel.innerHTML = 'hide'
            } else {
                password.type = 'password'
                passwordLabel.innerHTML = 'show'
            }

            password.focus()
        })

    </script>
    @endpush
    <div class="p-4 sm:ml-64 pt-20 h-full">
        <section class="p-5 overflow-y-auto mt-5">
            <div class="head lg:flex grid grid-cols-1 justify-between w-full">
                <x-page-header
                    title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
                    :breadcrumbs="[
                        ['label' => 'Dashboard', 'url' => route('dashboard')],
                        ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                        ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
                    ]"
                />
            </div>
            <div class="card bg-white p-5 mt-4 border rounded-md w-full relative">
                <form action="{{ route('user.store') }}" method="POST" class="w-full mx-auto space-y-4" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <x-label-default for="" value="Nama Petugas">Nama Petugas</x-label-default>
                        <x-input-default name="name" type="text" value="{{ old('name') }}" placeholder="Masukkan Nama Petugas"></x-input-default>
                    </div>

                    <div>
                        <x-label-default for="" value="Email Petugas">Email</x-label-default>
                        <x-input-default name="email" type="email" value="{{ old('email') }}" placeholder="Masukkan Email"></x-input-default>
                    </div>
                    <div>
                        <x-label-default for="" value="Password">Password</x-label-default>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 right-0 flex items-center px-2">
                                <input class="hidden js-password-toggle" id="toggle" type="checkbox" />
                                <label class="bg-gray-300 hover:bg-gray-400 rounded px-2 py-1 text-sm text-gray-600 font-mono cursor-pointer js-password-label" for="toggle">show</label>
                            </div>
                            <x-input-default name="password" type="password" value="{{ old('password') }}" class="js-password" placeholder="Masukkan Password"></x-input-default>
                        </div>
                    </div>
                    <div>
                        <x-label-default>Hak Akses</x-label-default>
                        <select name="hak_akses" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" id="">
                            <option value="0">Pilih Hak Akses</option>
                            <option value="super-admin">Super Admin</option>
                            <option value="admin-gudang">Admin Gudang</option>
                            <option value="admin-produksi">Admin Produksi</option>
                        </select>
                    </div>

                    <hr>
                    <div class="flex justify-end gap-2 align-middle content-center bg-slate-100 p-3 rounded-md">
                        <div>
                            <x-primary-button type="submit">Simpan</x-primary-button>
                        </div>
                        <div>
                            <x-danger-button type="reset">Batal</x-danger-button>
                        </div>

                    </div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
