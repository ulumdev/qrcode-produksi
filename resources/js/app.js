import './bootstrap';
import 'flowbite';
import $ from 'jquery';
import 'datatables.net';
import 'datatables.net-dt';

import Alpine from 'alpinejs';

// Inisialisasi DataTables
$(document).ready(function () {
    $('#myTable').DataTable();
});

window.Alpine = Alpine;

Alpine.start();
