<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['Employee_ID']) || !isset($_SESSION['level'])) {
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

$vocher = viewVocher($konek);
$jenis = viewTiketOnline($konek);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!--bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
    <link rel="stylesheet" href="../asset/style.css">

    <title>Manajemen Tiket</title>

</head>
  <nav>
    <?php require 'nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid py-5 d-flex justify-content-center">
        <div class="table-wrapper">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-wrapper mx-auto">
                        <!-- Table -->
                        <div class="table-responsive custom-scroll">
                            <table class="table table-striped table-bordered mb-0">
                                <form id="recordPengunjung" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <input type="hidden" id="idVocher" name="idVocher">
                                                <div class="mb-3 row">
                                                    <label for="up_type" class="col-sm-4 col-form-label">Jenis Tiket</label>
                                                    <div class="col-sm-8">
                                                        <select class="custom-select" id="type" name="type" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="penerima" class="col-sm-4 col-form-label">Jumlah</label>
                                                    <div class="col-sm-8">
                                                        <input type="tel" class="form-control" id="qty" name="qty"
                                                        inputmode="numeric" maxlength="3" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="pemohon" class="col-sm-4 col-form-label">Nama Pembeli</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="validasi" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascrip -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous">
    </script>
    <script>
      feather.replace();
    </script>

    <script>
                // Ambil data laporan dari PHP
        let tiket = <?= json_encode($vocher); ?>;
        let filteredData = [...tiket];
        let currentPage = 1;
        const lengthSelect = document.getElementById("lengthSelect");

        document.addEventListener("DOMContentLoaded", function () {
            const viewTiket = <?= json_encode($jenis ?? []); ?>;
            const pilihTiket = document.getElementById("type");

            pilihTiket.innerHTML = '<option value="">---Jenis Tiket---</option>';

            viewTiket.forEach(item => {
                const option = document.createElement('option');
                option.value = item.nama_tiket;
                option.textContent = item.nama_tiket;
                pilihTiket.appendChild(option);
            });

        });

        $('#recordPengunjung').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=record_pengunjung';
            $.ajax({
                url : '../asset/fungsi.php',
                method : 'POST',
                data : formData,
                success : function(res) {
                    let response = {};
                    try{
                        response = JSON.parse(res);
                    } catch (e) {
                        console.error("Error bujan JSON:", res);
                        Swal.fire({
                            title: 'Error',
                            text: 'Format respon salah',
                            icon: 'error'
                        });
                        return;
                    }
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success',
                            text: 'Data Berhasil Disimpan',
                            icon: 'success'
                        }).then(() => {
                            location.reload();
                        });
                    } else if(response.status === "nomorin"){
                            Swal.fire({
                                icon: 'warning',
                                title: 'nomor sudah ada',
                                text: 'silahkan gunakan nomor yang lain.',
                                showConfirmButton: true,
                                confirmButtonText: 'Oke',
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Data Gagal Disimpan',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    }
                },
            });
        });
    </script>
</body>
</html>