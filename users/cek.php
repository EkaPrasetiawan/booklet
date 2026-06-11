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

require 'ps.php'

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
    <link rel="stylesheet" href="../asset/style2.css">
</head>
  <nav>
    <?php require '../asset/nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <div class="row"></div>
        <div class="row min-vh-100 justify-content-center align-items-start py-5">
            <div class="col-md-4 t-5">
                <div class="card">
                    <img src="../asset/logo1.png" alt="">
                    <h3 class="text-center mb-4">Cek Validasi Booklet</h3>
                    <div class="card-body" style="margin-top: 15px">
                        <form id="formCek" autocomplete="off">
                            <div class="form-group">
                                <label>Masukkan Nomor Booklet (6 digit)</label>
                                <input type="text" name="noBooklet" id="noBooklet" class="form-control" maxlength="6" pattern="^\d{6}$" inputmode="numeric" required
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6);"/>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Cek</button>
                        </form>
                        <div id="hasil" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("formCek").addEventListener("submit", function(e) {
            e.preventDefault();
            const noBooklet = document.getElementById("noBooklet").value;

            if (!/^\d{6}$/.test(noBooklet)) {
                document.getElementById("hasil").innerHTML = '<div class="alert alert-danger">Nomor harus 6 digit angka.</div>';
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "cek.php", true); // kirim ke file ini sendiri
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

            xhr.onload = function () {
                document.getElementById("hasil").innerHTML = this.responseText;
                document.getElementById("noBooklet").value = "";
            };

            xhr.send("noBooklet=" + encodeURIComponent(noBooklet));
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      feather.replace();
    </script>
</body>
</html>