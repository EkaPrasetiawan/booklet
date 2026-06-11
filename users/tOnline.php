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

$nTiket = viewTiketOnline($konek);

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
    <?php require '../asset/nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid py-5 d-flex justify-content-center">
        <div class="table-wrapper">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3 align-items-start">
                        <div class="btn"> 
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahJenisTiket">
                            <i data-feather="plus"></i> Add
                            </button>
                        </div>
                    </div>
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
                                        <th scope="col">Nama Tiket</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="listJenis"></tbody>
                            </table>
                        </div>
    
                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
                            </nav>
                        </div>
                    </div>
                    <!-- Modal tambah Jenis Tiket -->
                    <div class="modal fade" id="tambahJenisTiket" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Jenis Tiket Online</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="addJenisTiket" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mb-3 row">
                                                    <label for="judul" class="col-sm-4 col-form-label">Nama Tiket</label>
                                                    <div class="col-sm-8">
                                                        <input type="tel" class="form-control" id="judul" name="judul" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="validasi" class="btn btn-success">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- akhir modal tambah jeis -->
                    <!-- Modal update jenis Vocher -->
                    <div class="modal fade" id="updateJenisTikeet" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Update Jenis Tiket</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="editJenisTiket" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <input type="hidden" class="form-control" id="idJenis" name="idJenis">
                                                <div class="mb-3 row">
                                                    <label for="upJudul" class="col-sm-4 col-form-label">Judul Tiket</label>
                                                    <div class="col-sm-8">
                                                        <input type="tel" class="form-control" id="upJudul" name="upJudul" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="validasi" class="btn btn-success">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- akhir modal update jenis Vocher -->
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
        let nTiket = <?= json_encode($nTiket); ?>;
        let filteredData = [...nTiket];
        let currentPage = 1;
        const lengthSelect = document.getElementById("lengthSelect");

        function renderTable(data, limit) {
            const tbody = document.getElementById("listJenis");
            let html ="";
            const start = (currentPage - 1) * limit;
            const end = start + limit;

            const slic = data.slice(start, end);
             slic.forEach((item, index) => {
                html += `
                    <tr>
                        <td class="text-center">${start + index + 1}</td>
                        <td>${item.nama_tiket}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning btnUpdateJenis" data-toggle="modal" data-target="#updateJenisTikeet"
                                data-id="${item.id}" data-type="${item.nama_tiket}">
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
            filteredData = nTiket.filter(item =>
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

        $('#addJenisTiket').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=tambah_jenisTiket';
            $.ajax({
                url : '../asset/fungsi.php',
                method : 'POST',
                data : formData,
                success : function(res) {
                    console.log("respon server ; ", res);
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
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btnUpdateJenis') || e.target.closest('.btnUpdateJenis')) {
                const button = e.target.closest('.btnUpdateJenis');
                const id = button.getAttribute('data-id');
                const type = button.getAttribute('data-type');
                $('#idJenis').val(id);
                $('#upJudul').val(type);
                $('#updateJenisTiket').modal('show');
            }
        });

        $('#editJenisTiket').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=update_jenisTiket';
            $.ajax({
                url : '../asset/fungsi.php',
                method : 'POST',
                data : formData,
                success : function(res) {
                    // console.log("respon server ; ", res);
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
                            text: 'Data Berhasil Diupdate',
                            icon: 'success'
                        }).then(() => {
                            location.reload();
                        });
                    } else if(response.status === "nochange"){
                            Swal.fire({
                                icon: 'warning',
                                title: 'Tidak Ada Perubahan',
                                text: 'Tidak ada perubahan data yang dilakukan.',
                                showConfirmButton: true,
                                confirmButtonText: 'Oke',
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Data Gagal Diupdate',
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
        renderTable(nTiket, 10);
    </script>
</body>
</html>