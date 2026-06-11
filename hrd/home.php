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

require '../users/fungsi.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="../asset/style.css">

    <!--bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.3.1/css/dataTables.bootstrap4.css"/>

    <title>Data Penjualan</title>

</head>
  <nav>
    <?php require 'nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <h2 class="text-center mt-2 mb-2">Monitoring Penjualan Booklet</h2>
        <div class="row justify-content-md-center">
            <div class="col-lg-5 col-md-12 mb-4">
                <div class="card p-3 shadow">
                    <canvas id="grafikVendor" class="canvas"></canvas>
                </div>
            </div>
            <div class="col-lg-5 col-md-12 mb-4">
                <div class="card p-3 shadow">
                    <canvas id="grafikWK" class="canvas"></canvas>
                </div>
            </div>
        </div>
        <div class="row justify-content-md-center">
            <div class="col-lg-5 col-md-12 mb-4">
                <div class="card p-3 shadow">
                    <table id="tabelLapAgency" class="table table-bordered table-striped">
                        <thead class="table-info">
                            <tr>
                                <th>Nama Vendor</th>
                                <th>Jumlah Pengambilan</th>
                                <th>Terjual</th>
                                <th>Belum terjual</th>
                            </tr>
                        </thead>
                        <tbody id="lapven">
                            <!-- Diisi dengan JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-5 col-md-12 mb-4">
                <div class="card p-3 shadow">
                    <table id="tabelLaporan" class="table table-bordered table-striped">
                        <thead class="table-info">
                            <tr>
                                <th>Nama karyawan</th>
                                <th>Jumlah Pengambilan</th>
                                <th>Terjual</th>
                                <th>Belum terjual</th>
                            </tr>
                        </thead>
                        <tbody id="laporanBody">
                            <!-- Diisi dengan JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx1 = document.getElementById('grafikVendor').getContext('2d');
        const chartVendor = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?=json_encode($vendor); ?>,
                datasets: [{
                    label: 'Penjualan Booklet',
                    data: <?= json_encode($jumlah); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }
            }
        });
    </script>
    <script>
        const ctx2 = document.getElementById('grafikWK').getContext('2d');
        const chartWK = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: <?=json_encode($karyawan); ?>,
                datasets: [{
                    label: 'Penjualan Booklet',
                    data: <?= json_encode($jumlah1); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }
            }
        });
    </script>
    <script>
        // Ambil data laporan dari PHP
        const laporan = <?= json_encode($laporan); ?>;
        const tbody = document.getElementById("laporanBody");
        laporan.forEach(item => {
            const row = document.createElement("tr");

            row.innerHTML = `
                <td>${item.marketing_id.substring(7)}</td>
                <td>${item.total_data}</td>
                <td>${item.terisi}</td>
                <td>${item.belum_terisi}</td>
            `;

            tbody.appendChild(row);
        });
    </script>
    <script>
        const laporanVen = <?= json_encode($lapVen); ?>;
        const tbodyVen = document.getElementById("lapven");
        laporanVen.forEach(item => {
            const row = document.createElement("tr");

            row.innerHTML = `
                <td>${item.vendor_name ? item.vendor_name.substring(3) : '-'}</td>
                <td>${item.total_data1}</td>
                <td>${item.terjual}</td>
                <td>${item.belum_terjual}</td>
            `;

            tbodyVen.appendChild(row);
        });
    </script>

    <!-- Javascrip -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous">
    </script>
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
        $(document).ready(function() {
            $('#tabelLaporan').DataTable({
                pageLength: 5
            });
            $('#tabelLapAgency').DataTable({
                pageLength: 5
            });
        });
    </script>
    <script>
      feather.replace();
    </script>

</body>
</html>