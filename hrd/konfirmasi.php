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
    4 => 'hrd'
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
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.3.1/css/dataTables.bootstrap4.css"/>

    <title>Pembayaran</title>

</head>
  <nav>
    <?php require 'nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <div class="row justify-content-md-center">
            <div class="col-10 p-5">
                <table id="dtLaporan" class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th scope="col">NO</th>
                    <th scope="col">Nama karyawan</th>
                    <th scope="col">Pengambilan</th>
                    <th scope="col">Terjual</th>
                    <th scope="col">Belum Terjual</th>
                    <th scope="col">Dibayar</th>
                    <th scope="col">Belum dibayar</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody id="konfirmasi">
                </tbody>
              </table>
            </div>
        </div>
    </div>

    <script>
        // Ambil data laporan dari PHP
        const laporan = <?= json_encode($konfirmasi); ?>;
        const tbody = document.getElementById("konfirmasi");
        console.log("Laporan:", laporan);
        laporan.forEach((item, index) => {
            const row = document.createElement("tr");
            const phone = item.telp_hp ? item.telp_hp.replace(/^0/, '') : '';
            console.log(phone);
            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${item.marketing_id.substring(7)}</td>
                <td>${item.total_pengambilan}</td>
                <td>${item.terjual}</td>
                <td>${item.belum_terjual}</td>
                <td>${item.dibayar}</td>
                <td>${item.belum_dibayar}</td>
                <td>
                    ${phone ? `
                        <a href="https://wa.me/62${phone}" 
                        target="_blank" class="btn btn-sm btn-success">
                        <i data-feather="message-circle"></i> WhatsApp
                        </a>` : `<span class="text-muted">Tidak ada nomor</span>`
                    }
                </td>
            `;
            tbody.appendChild(row);
        });
    </script>

    
    <!-- Javascrip -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous">
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.bootstrap4.js"></script>
    <script type="text/javascript">
      $('#dtLaporan').DataTable();
    </script>
    <script>
      feather.replace();
    </script>

</body>
</html>