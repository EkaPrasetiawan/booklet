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

require 'modul.php'

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Booklet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>
    <link rel="stylesheet" href="../asset/style.css">
</head>
  <nav>
    <?php require 'nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <div class="row"></div>
        <div class="row min-vh-100 justify-content-center align-items-start py-5">
            <div class="col-md-4 t-5">
                <div class="card">
                    <img src="../asset/logo1.png" alt="">
                    <h3 class="text-center mb-4">Validasi Vocher</h3>
                    <div class="card-body" style="margin-top: 15px">
                        <form id="formVocher" autocomplete="off">
                            <label>Masukn 6 digit Nomor Vocher</label>
                            <!-- <small class="form-text text-muted">6 digit no vocher</small> -->
                            <div class="row">
                                <div class="col-12 col-md-6 mb-2">
                                    <input type="tel" class="form-control" id="numberSt" name="numberSt" placeholder="Start Nomor"
                                    inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                </div>
                                <div class="col-12 col-md-6 mb-2">
                                    <input type="tel" class="form-control" id="numberNd" name="numberNd" placeholder="End Nomor"
                                    inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Cek</button>
                        </form>
                        <div id="loading" class="text-center mt-3" style="display:none;">
                            <div class="spinner-border text-primary" role="status"></div>
                            <div>Memeriksa vocher...</div>
                        </div>
                        <div id="hasil" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      feather.replace();
    </script>
    <script>
        $('#formVocher').submit(function(e){
            e.preventDefault();
            const formData = $(this).serialize() + '&aksi=cek_vocher';

            $.ajax({
                url: '../asset/fungsi.php',
                method: 'POST',
                data: formData,
                success: function(res){
                    console.log("respon server:", res);
                    $('#loading').hide();
                    let response = {};
                    try{
                        response = JSON.parse(res);
                    } catch(e){
                        Swal.fire({
                            title: 'Error',
                            text: 'Format respon salah',
                            icon: 'error'
                        });
                        return;
                    }

                    let html = "";
                    if(response.status === "success"){
                        if(response.data.isUsed){
                            html = `
                                <div class="alert alert-danger text-center">
                                    <strong>Vocher sudah digunakan</strong><br>
                                    Pada Tanggal ${response.data.used_at}
                                </div>
                            `;

                        } else if(response.data.isExpired){
                            html = `
                                <div class="alert alert-danger text-center">
                                    <strong>Vocher sudah expired</strong><br>
                                    Pada ${response.data.expired}
                                </div>
                            `;
                        } else {
                            html = `
                                <div class="alert alert-success">
                                    <strong>Jenis:</strong> ${response.data.vocher_head}<br>
                                    <strong>Penerima:</strong> ${response.data.penerima}<br>
                                    <strong>Expired:</strong> ${response.data.expired}<br>
                                    <div class="d-flex justify-content-end mt-3">
                                        <button class="btn btn-primary btnVerifikasi"
                                            data-start="${$('#numberSt').val()}"
                                            data-end="${$('#numberNd').val()}">
                                            Verifikasi
                                        </button>
                                    </div>
                                </div>
                            `;
                        }

                    } else if(response.status === "not_found"){
                        html = `
                            <div class="alert alert-warning text-center">
                                <strong>Data Vocher tidak ditemukan</strong>
                            </div>
                        `;
                    } else {
                        html = `
                            <div class="alert alert-danger text-center">
                                <strong>${response.message}</strong>
                            </div>
                        `;
                    }
                    $('#hasil').html(html);
                }
            });
        });

        //verivikasi vocher
        $(document).on('click', '.btnVerifikasi', function(){
            let btn = $(this); // simpan tombol yg diklik
            btn.prop('disabled', true);
            const numberSt = btn.data('start');
            const numberNd = btn.data('end');

            $.ajax({
                url: '../asset/fungsi.php',
                method: 'POST',
                data: {
                    aksi: 'verifikasi_vocher',
                    numberSt: numberSt,
                    numberNd: numberNd
                },
                success: function(res){
                    let response = {};
                    try{
                        response = JSON.parse(res);
                    } catch(e){
                        $('#hasil').html(`
                            <div class="alert alert-danger text-center">
                                Terjadi kesalahan sistem
                            </div>
                        `);
                        btn.prop('disabled', false);
                        return;
                    }
                    if(response.status === "success"){
                        //reset input
                        $('#formVocher')[0].reset();
                        // reset hasil pecarian
                        $('#hasil').html('');
                        //Sembunyikan tombol
                        $('.btnVerifikasi').remove();
                    } else {

                        $('#hasil').html(`
                            <div class="alert alert-danger text-center">
                                ${response.message}
                            </div>
                        `);

                        btn.prop('disabled', false);
                    }
                },
                error: function(){

                    $('#hasil').html(`
                        <div class="alert alert-danger text-center">
                            Gagal menghubungi server
                        </div>
                    `);

                    btn.prop('disabled', false);
                }
            });

        });
    </script>
</body>
</html>