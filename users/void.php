<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Employee_ID']) || !isset($_SESSION['level']) ) {
    header('Location: ../index.php');
    exit;
}
// Cek level sesuai folder
$currentLevel = $_SESSION['level'];
$currentFolder = basename(dirname(__FILE__)); // ambil nama folder saat ini

$allowedFolders = [
    8 => 'users',
    5 => 'fat',
    4 => 'hrd',
    9 => 'staff'
];

if (!isset($allowedFolders[$currentLevel]) || $allowedFolders[$currentLevel] !== $currentFolder) {
    header('Location: ../index.php');
    exit;
}

require '../asset/fungsi.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../asset/style.css">

    <!--bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>

    <title>Data Penjualan</title>

</head>
  <nav>
    <?php require '../asset/nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <h2 class="text-center mt-5 mb-2">Void Booklet</h2>
        <div class="row justify-content-md-center">
            <div class="col-lg-5 col-md-12 mb-4">
                <div class="card p-3 shadow">
                    <form id="reture" autocomplete="off">
                        <div class="form-group">
                            <label>Masukkan Nomor Booklet</label>
                            <input type="text" name="noBooklet" id="noBooklet" class="form-control" maxlength="6" pattern="^\d{6}$" inputmode="numeric"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6);"/>
                        </div>
                        <button id="btnReture" class="btn btn-primary btn-block"><i data-feather="refresh-cw"></i> Reture</button>
                    </form>
                </div>
            </div>

            <!-- Modal Validasi Pembayaran -->
            <div class="modal fade" id="modalVoid" tabindex="-1" aria-labelledby="modalVoidLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Validasi Pembayaran Booklet <span id="modalMarketingName"></h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Nomor Booklet:</strong> <span id="modalNomorBooklet"></span></p>
                            <p><strong>Nama Sales:</strong> <span id="modalNama"></span></p>
                            <p><strong>Tanggal Pengambilan:</strong> <span id="modalTgl_ambil"></span></p>
                            <p><strong>Nomor Pengambilan:</strong> <span id="modalNo_ambil"></span></p>
                            <input type="hidden" id="modalBookletNo">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button id="btnKosongkanData" class="btn btn-danger">Void</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- Javascrip -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
      feather.replace();
    </script>

    <script>
        $('#btnReture').on('click', function (e) {
            e.preventDefault();
            const bookletNo = $('#noBooklet').val().trim();

            if (!bookletNo) {
                // Swal.fire('Perhatian', 'Silakan masukkan nomor booklet terlebih dahulu!', 'info', 2000);
                Swal.fire({
                icon: 'info',
                title: 'Silakan masukkan nomor booklet!',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
                });
                return;
            }

            $.ajax({
                url: '../asset/fungsi.php',
                method: 'POST',
                data: { aksi: 'ambil_detail_booklet', booklet_no: bookletNo },
                success: function (res) {
                    const data = JSON.parse(res);
                    if (data.status === 'not_found') {
                        Swal.fire('Oops', 'Data tidak ditemukan.', 'warning',2000 );
                    } else {
                        $('#modalNomorBooklet').text(bookletNo);
                        $('#modalNama').text(data.marketing_id.substring(7));
                        $('#modalTgl_ambil').text(data.tgl_pengambilan);
                        $('#modalNo_ambil').text(data.journal_number);
                        $('#modalBookletNo').val(bookletNo);
                        $('#noBooklet').val(''); //kosongkan kolom
                        $('#modalVoid').modal('show');
                    }
                }
            });
        });

        $('#btnKosongkanData').on('click', function () {
            const bookletNo = $('#modalBookletNo').val();

            Swal.fire({
                title: 'Yakin ingin mengosongkan data?',
                icon: 'warning',
                // timer: 2000,
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '../asset/fungsi.php',
                        method: 'POST',
                        data: { aksi: 'kosongkan_data', booklet_no: bookletNo },
                        success: function (res) {
                            if (res.trim() === 'sukses') {
                                Swal.fire('Berhasil', 'Data telah dikosongkan.', 'success');
                                $('#modalVoid').modal('hide');
                            } else {
                                Swal.fire('Gagal', 'Tidak dapat mengosongkan data.', 'error');
                            }
                        }
                    });
                }
            });
        });
    </script>


</body>
</html>