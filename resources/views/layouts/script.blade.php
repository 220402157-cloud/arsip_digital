<script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('lte/dist/js/adminlte.min.js') }}"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function () {
    var table = $('#tabelSurat').DataTable({
        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(disaring dari total _MAX_ data)",
            search: "cari:",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        },
        dom:
            // Baris atas: lengthMenu kiri & search kanan
            "<'row mb-3'<'col-md-6 d-flex align-items-center justify-content-start'l>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'f>>" +
            // Isi tabel
            "<'row'<'col-sm-12'tr>>" +
            // Baris bawah: pagination kiri & info kanan
            "<'row mt-3'<'col-md-6 d-flex align-items-center justify-content-start'p>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'i>>",
        pageLength: 10,
        responsive: true
    });

    // Ubah label "Tampilkan" agar sejajar dengan dropdown
    $('#tabelSurat_length label').addClass('d-flex align-items-center gap-2 mb-0');

    // Ubah label "Cari" agar sejajar dengan kolom input
    $('#tabelSurat_filter label').addClass('d-flex align-items-center gap-2 mb-0');
});
</script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function () {
    var table = $('#tabelIjazah').DataTable({
        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(disaring dari total _MAX_ data)",
            search: "Cari:",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        },
        dom:
            // Baris atas: lengthMenu kiri & search kanan
            "<'row mb-3'<'col-md-6 d-flex align-items-center justify-content-start'l>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'f>>" +
            // Isi tabel
            "<'row'<'col-sm-12'tr>>" +
            // Baris bawah: pagination kiri & info kanan
            "<'row mt-3'<'col-md-6 d-flex align-items-center justify-content-start'p>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'i>>",
        pageLength: 10,
        responsive: true
    });

    // Ubah label "Tampilkan" agar sejajar dengan dropdown
    $('#tabelIjazah_length label').addClass('d-flex align-items-center gap-2 mb-0');

    // Ubah label "Cari" agar sejajar dengan kolom input
    $('#tabelIjazah_filter label').addClass('d-flex align-items-center gap-2 mb-0');
});
</script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function () {
    var table = $('#tabelNilai').DataTable({
        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(disaring dari total _MAX_ data)",
            search: "Cari:",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        },
        dom:
            // Baris atas: lengthMenu kiri & search kanan
            "<'row mb-3'<'col-md-6 d-flex align-items-center justify-content-start'l>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'f>>" +
            // Isi tabel
            "<'row'<'col-sm-12'tr>>" +
            // Baris bawah: pagination kiri & info kanan
            "<'row mt-3'<'col-md-6 d-flex align-items-center justify-content-start'p>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'i>>",
        pageLength: 10,
        responsive: true
    });

    // Ubah label "Tampilkan" agar sejajar dengan dropdown
    $('#tabelNilai_length label').addClass('d-flex align-items-center gap-2 mb-0');

    // Ubah label "Cari" agar sejajar dengan kolom input
    $('#tabelNilai_filter label').addClass('d-flex align-items-center gap-2 mb-0');
});
</script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function () {
    var table = $('#tabelArsip').DataTable({
        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(disaring dari total _MAX_ data)",
            search: "Cari:",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        },
        dom:
            // Baris atas: lengthMenu kiri & search kanan
            "<'row mb-3'<'col-md-6 d-flex align-items-center justify-content-start'l>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'f>>" +
            // Isi tabel
            "<'row'<'col-sm-12'tr>>" +
            // Baris bawah: pagination kiri & info kanan
            "<'row mt-3'<'col-md-6 d-flex align-items-center justify-content-start'p>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'i>>",
        pageLength: 10,
        responsive: true
    });

    // Ubah label "Tampilkan" agar sejajar dengan dropdown
    $('#tabelArsip_length label').addClass('d-flex align-items-center gap-2 mb-0');

    // Ubah label "Cari" agar sejajar dengan kolom input
    $('#tabelArsip_filter label').addClass('d-flex align-items-center gap-2 mb-0');
});
</script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function () {
    var table = $('#tabelBank').DataTable({
        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(disaring dari total _MAX_ data)",
            search: "Cari:",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        },
        dom:
            // Baris atas: lengthMenu kiri & search kanan
            "<'row mb-3'<'col-md-6 d-flex align-items-center justify-content-start'l>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'f>>" +
            // Isi tabel
            "<'row'<'col-sm-12'tr>>" +
            // Baris bawah: pagination kiri & info kanan
            "<'row mt-3'<'col-md-6 d-flex align-items-center justify-content-start'p>" +
            "<'col-md-6 d-flex align-items-center justify-content-end'i>>",
        pageLength: 10,
        responsive: true
    });

    // Ubah label "Tampilkan" agar sejajar dengan dropdown
    $('#tabelBank_length label').addClass('d-flex align-items-center gap-2 mb-0');

    // Ubah label "Cari" agar sejajar dengan kolom input
    $('#tabelBank_filter label').addClass('d-flex align-items-center gap-2 mb-0');
});
</script>

@stack('scripts')
