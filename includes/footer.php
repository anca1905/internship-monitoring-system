                    </div>
                    <!-- END kt_content_container -->
                </div>
                <!-- END kt_post -->
            </div>
            <!-- END kt_content -->
            
            <!-- FOOTER -->
            <div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
                <div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                    <div class="text-dark order-2 order-md-1">
                        <span class="text-muted fw-bold me-1"><?= date('Y') ?>&copy;</span>
                        <a href="#" class="text-gray-800 text-hover-primary fw-bold">SMK Pelayaran Niaga Bombana</a>
                    </div>
                    <div class="text-muted fs-7 order-1 order-md-2">
                        Sistem Informasi Monitoring Praktik Kerja Lapangan
                    </div>
                </div>
            </div>
        </div>
        <!-- END kt_wrapper -->
    </div>
</div>
<!-- END Root -->

<!-- Javascript from Demo 1 Template -->
<script src="<?= $base_url ?>/assets/demo1/dist/assets/plugins/global/plugins.bundle.js"></script>
<script src="<?= $base_url ?>/assets/demo1/dist/assets/js/scripts.bundle.js"></script>

<!-- DataTables -->
<script src="<?= $base_url ?>/assets/demo1/dist/assets/plugins/custom/datatables/datatables.bundle.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTables with Mobile Responsive Layout
    $('.init-datatable').DataTable({
        "language": {
            "search": "",
            "searchPlaceholder": "Cari data...",
            "lengthMenu": "Tampilkan _MENU_",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "infoEmpty": "0 data",
            "infoFiltered": "(disaring dari _MAX_ total)",
            "zeroRecords": "Tidak ada data yang ditemukan"
        },
        "dom": "<'row g-3 mb-4'<'col-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-start'l><'col-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-end'f>>" +
               "<'table-responsive'tr>" +
               "<'row g-3 mt-4'<'col-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i><'col-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>>",
        "initComplete": function() {
            $('.dataTables_length select').addClass('form-select form-select-sm form-select-solid mx-2').css('width', '80px');
            $('.dataTables_length').addClass('d-flex align-items-center text-gray-700 fw-bold flex-wrap justify-content-center justify-content-md-start');
            $('.dataTables_filter input').addClass('form-control form-control-sm form-control-solid').css({'max-width':'100%', 'width':'240px'});
            $('.dataTables_filter').addClass('d-flex align-items-center justify-content-center justify-content-md-end w-100');
            $('.dataTables_info').addClass('text-gray-700 fw-bold fs-7 text-center text-md-start');
        }
    });

    // Mobile Drawer Toggle Handler
    $('#kt_aside_mobile_toggle').on('click', function(e) {
        e.preventDefault();
        var aside = $('#kt_aside');
        aside.toggleClass('drawer-on');
        
        if (aside.hasClass('drawer-on')) {
            if ($('#kt_aside_backdrop').length === 0) {
                $('<div id="kt_aside_backdrop" class="drawer-overlay" style="position:fixed;top:0;left:0;bottom:0;right:0;background:rgba(0,0,0,0.5);z-index:1003;"></div>')
                    .appendTo('body')
                    .on('click', function() {
                        aside.removeClass('drawer-on');
                        $(this).fadeOut(200, function() { $(this).remove(); });
                    });
            }
        } else {
            $('#kt_aside_backdrop').fadeOut(200, function() { $(this).remove(); });
        }
    });

    $('#kt_aside_mobile_close').on('click', function(e) {
        e.preventDefault();
        $('#kt_aside').removeClass('drawer-on');
        $('#kt_aside_backdrop').fadeOut(200, function() { $(this).remove(); });
    });

    // Auto close drawer when link inside aside is clicked on mobile
    $('.aside-menu .menu-link').on('click', function() {
        if ($(window).width() < 992) {
            $('#kt_aside').removeClass('drawer-on');
            $('#kt_aside_backdrop').remove();
        }
    });
});
</script>

<!-- SweetAlert2 (Global Functions) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(url, nama) {
    Swal.fire({
        title: 'Hapus Data?',
        html: nama ? `Anda akan menghapus <strong>${nama}</strong>.<br><small class="text-danger">Tindakan ini tidak dapat dibatalkan.</small>` : 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f8285a',
        cancelButtonColor: '#b5b5c3',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-light'
        }
    }).then(result => {
        if (result.isConfirmed) window.location.href = url;
    });
}

(function () {
    const p = new URLSearchParams(window.location.search);
    if (p.get('success')) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: decodeURIComponent(p.get('success')),
            showConfirmButton: false,
            timer: 2000
        });
        history.replaceState(null, '', location.pathname);
    }
    if (p.get('error')) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: decodeURIComponent(p.get('error')),
            confirmButtonColor: '#3699ff'
        });
        history.replaceState(null, '', location.pathname);
    }
})();
</script>
</body>
</html>
