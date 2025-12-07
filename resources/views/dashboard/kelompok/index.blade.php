<x-app-layout>
    @include('dashboard.kelompok.modal.create')

    <div class="p-4 sm:ml-64 pt-20 h-screen">
        <x-page-header
            title="{{ ucfirst(str_replace('-', ' ', Request::segment(count(Request::segments())))) }}"
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => route('dashboard')],
                ['label' => ucfirst(request()->segment(2)), 'url' => url(request()->segment(1))],
                ['label' => ucfirst(request()->segment(3) ?? 'Detail'), 'url' => '#']
            ]"
        />

        <div class="p-4 border rounded-sm">
            <div class="flex justify-end items-center mb-4">
                <button type="button" id="create-button"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300
                               font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700
                               focus:outline-none dark:focus:ring-blue-800">
                    <i class="fas fa-plus mr-2"></i>Tambah Jenis Varietas
                </button>
            </div>
            <hr>

            <div class="relative overflow-x-auto mt-5">
                <table id="kelompok-table"
                       class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 p-5">
                        <tr>
                            <th scope="col" class="px-6 py-3">No</th>
                            <th scope="col" class="px-6 py-3">Kode</th>
                            <th scope="col" class="px-6 py-3">Nama</th>
                            <th scope="col" class="px-6 py-3">Dibuat Pada</th>
                            <th scope="col" class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class=" p-5 space-y-5 space-x-4">
                        <!-- DataTables isi otomatis -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('js')
    <script>
        $(document).ready(function() {
            var table = $('#kelompok-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('kelompok.data') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'kode', name: 'kode'},
                    {data: 'nama', name: 'nama'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ]
            });

            function openDrawer() {
                document.getElementById('kelompok-drawer').classList.remove('translate-x-full');
            }
            function closeDrawer() {
                document.getElementById('kelompok-drawer').classList.add('translate-x-full');
                resetForm();
            }
            function resetForm() {
                $('#kelompok-form')[0].reset();
                $('#edit-id').val('');
                $('.text-red-500').text('');
                $('#drawer-title').text('Tambah Jenis Kelompok');
            }

            $('#create-button').click(function() {
                resetForm(); openDrawer();
            });
            $('#cancel-button, #close-drawer').click(function() {
                closeDrawer();
            });

            // submit form
            $('#kelompok-form').submit(function(e) {
                e.preventDefault();
                $('.text-red-500').text('');
                var formData = new FormData(this);
                var url = $('#edit-id').val()
                    ? "{{ url('dashboard/master/kelompok') }}/" + $('#edit-id').val()
                    : "{{ route('kelompok.store') }}";
                var method = $('#edit-id').val() ? 'POST' : 'POST'; // pakai _method untuk update
                if($('#edit-id').val()) formData.append('_method', 'PUT');

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            closeDrawer();
                            table.ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('#error-' + key).text(value[0]);
                            });
                        } else {
                            Swal.fire({icon: 'error', title: 'Error', text: 'Terjadi kesalahan.'});
                        }
                    }
                });
            });

            // edit
            $(document).on('click', '.edit-button', function() {
                var id = $(this).data('id');
                $.get("{{ url('dashboard/master/kelompok') }}/" + id, function(response) {
                    $('#edit-id').val(response.id);
                    $('#kode').val(response.kode);
                    $('#nama').val(response.nama);
                    $('#drawer-title').text('Edit Jenis Varietas');
                    openDrawer();
                }).fail(function() {
                    Swal.fire({icon: 'error', title: 'Error', text: 'Gagal ambil data.'});
                });
            });

            // hapus
            $(document).on('click', '.delete-button', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('dashboard/master/kelompok') }}/" + id,
                            type: 'POST',
                            data: {_token: "{{ csrf_token() }}", _method: 'DELETE'},
                            success: function(response) {
                                if (response.success) {
                                    table.ajax.reload();
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Terhapus!',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({icon: 'error', title: 'Error', text: 'Gagal hapus data.'});
                            }
                        });
                    }
                });
            });

        });
    </script>
    @endpush
</x-app-layout>
