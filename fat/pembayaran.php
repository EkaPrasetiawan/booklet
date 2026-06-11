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

    <title>Pembayaran</title>

</head>
  <nav>
    <?php require 'nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid py-5 d-flex justify-content-center">
        <div class="tabel-wrapper">
            <div class="card-shadow-sm">
                <div class="card-body">
                    <div class="table-wrapper mx-auto">
                        <!-- Top Control -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center mb-2 mb-md-0">
                                <label class="mr-2 mb-0">Tampilkan</label>
                                <select id="lengthSelect" class="form-control form-control-sm w-auto">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="100">100</option>
                                </select>
                                <span class="ml-2">data</span>
                            </div>
                            <input type="text" id="searchInput"
                                class="form-control form-control-sm w-auto"
                                placeholder="Cari data...">
                        </div>
                        <!-- Table -->
                        <div class="table-responsive custom-scroll">
                            <table class="table table-striped table-bordered mb-0">
                                <thead>
                                    <tr class="text-center">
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
                                <tbody id="pembayaran"></tbody>
                            </table>
                        </div>
    
                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
                            </nav>
                        </div>
                    </div>
                    <!-- Modal Validasi Pembayaran -->
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form id="formValidasi" method="POST">
                                    <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Validasi Pembayaran Booklet <span id="modalMarketingName"></h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- <input type="hidden" name="marketing_id" id="editMarketingId"> -->
                                        <table class="table table-bordered">
                                            <thead>
                                            <tr>
                                                <th>NO</th>
                                                <th>NO Booklet</th>
                                                <th>Nama Pembeli</th>
                                                <th>Validasi</th>
                                            </tr>
                                            </thead>
                                            <tbody id="listBooklet">
                                            <!-- Akan diisi via JavaScript -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                    <button type="submit" name="validasi" class="btn btn-success">Simpan</button>
                                    </div>
                                </form>
                            </div>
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
        let allData = <?= json_encode($pembayaran); ?>;
        let filteredData = [...allData];
        let currentPage = 1;
        function renderTable(data, limit) {
            const tbody = document.getElementById("pembayaran");
            let html = "";

            const start = (currentPage - 1) * limit;
            const end = start + limit;

            const slicedData = data.slice(start, end);
            slicedData.forEach((item, index) => {
                html += `
                    <tr>
                        <td class="text-center">${start + index + 1}</td>
                        <td>${item.marketing_id.substring(7)}</td>
                        <td>${item.total_pengambilan}</td>
                        <td>${item.terjual}</td>
                        <td>${item.belum_terjual}</td>
                        <td>${item.dibayar}</td>
                        <td>${item.belum_dibayar}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal"
                                data-id="${item.marketing_id}" data-nama="${item.marketing_id.substring(7)}">
                                <i data-feather="edit-2"></i> Edit
                            </button>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
            feather.replace();
            renderPagination(data.length, limit);
        }

        function renderPagination(totalData, limit) {
            const pagination = document.getElementById("pagination");
            pagination.innerHTML = "";

            const totalPages = Math.ceil(totalData / limit);
            const maxVisible = 6;

            if (totalPages <= 1) return;
            let startPage, endPage;
            if (totalPages <= maxVisible) {
                // Kalau total halaman <= 6 tampil semua
                startPage = 1;
                endPage = totalPages;
            } else {
                if (currentPage <= 4) {
                    startPage = 1;
                    endPage = 4;
                } else if (currentPage >= totalPages - 3) {
                    startPage = totalPages - 3;
                    endPage = totalPages;
                } else {
                    startPage = currentPage - 1;
                    endPage = currentPage + 2;
                }
            }

            // Tombol halaman pertama
            pagination.innerHTML += `
                <li class="page-item ${currentPage === 1 ? 'active' : ''}">
                    <button class="page-link" onclick="changePage(1)">1</button>
                </li>
            `;

            // Titik awal
            if (startPage > 2) {
                pagination.innerHTML += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `;
            }

            // Halaman tengah
            for (let i = startPage; i <= endPage; i++) {
                if (i !== 1 && i !== totalPages) {
                    pagination.innerHTML += `
                        <li class="page-item ${i === currentPage ? 'active' : ''}">
                            <button class="page-link" onclick="changePage(${i})">${i}</button>
                        </li>
                    `;
                }
            }

            // Titik akhir
            if (endPage < totalPages - 1) {
                pagination.innerHTML += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `;
            }

            // Tombol halaman terakhir
            if (totalPages > 1) {
                pagination.innerHTML += `
                    <li class="page-item ${currentPage === totalPages ? 'active' : ''}">
                        <button class="page-link" onclick="changePage(${totalPages})">${totalPages}</button>
                    </li>
                `;
            }
        }

        function changePage(page) {
            currentPage = page;
            renderTable(filteredData, parseInt(lengthSelect.value));
        }

        document.getElementById("searchInput").addEventListener("input", function () {
            const keyword = this.value.toLowerCase();
            filteredData = allData.filter(item =>
                Object.values(item).some(value =>
                    String(value).toLowerCase().includes(keyword)
                )
            ); 
            currentPage = 1;
            renderTable(filteredData, parseInt(lengthSelect.value));
        });

        document.getElementById("lengthSelect").addEventListener("change", function () {
            currentPage = 1;
            renderTable(filteredData, parseInt(this.value));
        });

        $('#editModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const marketingId = button.data('id');
            const marketingNama = button.data('nama');

            $('#editMarketingId').val(marketingId);
            $('#modalMarketingName').text(`_${marketingNama}`);

            // AJAX ke PHP untuk ambil daftar booklet
            $.ajax({
            url: '../asset/fungsi.php',
            method: 'POST',
            data: { marketing_id: marketingId },
            success: function (response) {
                const data = JSON.parse(response);
                const tbody = document.getElementById("listBooklet");

                let html = ""; // Tampung dulu semua row
                if (data.length === 0) {
                    html = "<tr><td colspan='4' class='text-center'>Tidak ada data.</td></tr>";
                } else {

                    data.forEach((item, index) => {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.booklet_no}</td>
                                <td>${item.namaPembeli}</td>
                                <td>
                                    <input type="checkbox" 
                                        name="booklet_no[]" 
                                        value="${item.booklet_no}">
                                </td>
                            </tr>
                        `;
                    });
                }
                // Inject sekali saja ke DOM
                tbody.innerHTML = html;
            }
            });
        });

        $('#formValidasi').on('submit', function (e) {
            e.preventDefault();

            // Cek apakah ada checkbox yang dicentang
            const checked = $('input[name="booklet_no[]"]:checked');
            if (checked.length === 0) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Tidak ada data dipilih.',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            return;
            }

            const formData = $(this).serialize() + '&aksi=validasi_kredit';
            console.log("Data dikirim:", formData);

            $.ajax({
            url: '../asset/fungsi.php',
            method: 'POST',
            data: formData,
            success: function (res) {
                console.log("Respon dari fungsi.php:", res);
                if (res.trim() === "sukses") {
                    Swal.fire({
                    icon: 'success',
                    title: 'Validasi Berhasil',
                    text: 'Data pembayaran telah divalidasi.',
                    timer: 2000,
                    showConfirmButton: false
                    });

                    setTimeout(() => {
                    $('#editModal').modal('hide');
                    refreshTabelPembayaran();
                    }, 1500);
                }else {
                    Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat memproses.',
                    });
                }
            },
            });
        });

        function refreshTabelPembayaran() {
            $.ajax({
                url: '../asset/fungsi.php',
                method: 'POST',
                data: { aksi: 'get_pembayaran_terbaru' },
                success: function(response) {
                    const laporan = JSON.parse(response);
                    const tbody = document.getElementById("pembayaran");
                    tbody.innerHTML = "";

                    laporan.forEach((item, index) => {
                        const row = document.createElement("tr");
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${item.marketing_id.substring(7)}</td>
                            <td>${item.total_pengambilan}</td>
                            <td>${item.terjual}</td>
                            <td>${item.belum_terjual}</td>
                            <td>${item.dibayar}</td>
                            <td>${item.belum_dibayar}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal"
                                    data-id="${item.marketing_id}" data-nama="${item.marketing_id.substring(7)}">
                                    <i data-feather="edit-2"></i> Edit
                                </button>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                    feather.replace();
                }
            });
        }
        renderTable(allData, 10);
    </script>
</body>
</html>