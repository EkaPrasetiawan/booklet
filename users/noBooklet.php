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
$jenis = viewJenisVocher($konek);
$viewBooklet = getEmptyBookletNO($konek);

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
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahNoBooklet">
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
                                <tbody id="tampil_booklet"></tbody>
                            </table>
                        </div>
    
                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            <nav>
                                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
                            </nav>
                        </div>
                    </div>
                    <!-- Modal tambah Vocher -->
                    <div class="modal fade" id="tambahNoBooklet" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Nomor Booklet</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="addNoBooklet" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mb-3 row">
                                                    <label for="number" class="col-sm-4 col-form-label">Nomor Booklet</label>
                                                    <div class="col-sm">
                                                        <input type="tel" class="form-control" id="noStart" name="noStart"
                                                        inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                        <small class="form-text text-muted">6 digit no booklet</small>
                                                    </div>
                                                    <div class="col-sm">
                                                        <input type="tel" class="form-control" id="noEnd" name="noEnd"
                                                        inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="expired" class="col-sm-4 col-form-label">Expired</label>
                                                    <div class="col-sm-8">
                                                        <input type="date" class="form-control" id="expired" name="expired" required>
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
        $('#addNoBooklet').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=tambah_noBooklet';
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
                    } else if(response.status === "exist"){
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
                            text: res.message || 'Data Gagal Disimpan',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    }
                },
                //error lain lain
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);

                    Swal.fire({
                        title: 'Server Error',
                        text: 'Tidak dapat terhubung ke server',
                        icon: 'error'
                    });
                }
            });
        });

        //tampil nomor booklet kosong
        let booklet = <?= json_encode($viewBooklet); ?>;
        let filteredBooklet = [...booklet];
        let currentPage = 1;

        function renderBooklet(data, limit) {
            const tbody = document.getElementById("tampil_booklet");
            let html = "";

            const perPage = 100;
            const start = (currentPage - 1) * perPage;
            const end = start + perPage;

            const slice = data.slice(start, end);

            let perRow = 10;

            for (let i = 0; i < slice.length; i += perRow) {
                html += "<tr>";

                let rowData = slice.slice(i, i + perRow);

                rowData.forEach(item => {
                    html += `<td class="text-center">${item.booklet_no}</td>`;
                });

                // biar tetap 10 kolom
                while (rowData.length < perRow) {
                    html += `<td></td>`;
                    rowData.push("");
                }

                html += "</tr>";
            }

            tbody.innerHTML = html;
            renderPagination(data.length, perPage);
        }

        function renderPagination(totalData, perPage) {
            const pagination = document.getElementById("pagination");
            pagination.innerHTML = "";

            const totalPages = Math.ceil(totalData / perPage);

            for (let i = 1; i <= totalPages; i++) {
                pagination.innerHTML += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <button class="page-link" onclick="changePage(${i})">${i}</button>
                    </li>
                `;
            }
        }

        function changePage(page) {
            currentPage = page;
            renderBooklet(filteredBooklet, parseInt(lengthSelect.value));
        }

        document.getElementById("searchInput").addEventListener("input", function () {
            const keyword = this.value.toLowerCase();

            filteredBooklet = booklet.filter(item =>
                item.booklet_no.toLowerCase().includes(keyword)
            );

            currentPage = 1;
            renderBooklet(filteredBooklet, parseInt(lengthSelect.value));
        });

        document.getElementById("lengthSelect").addEventListener("change", function () {
            currentPage = 1;
            renderBooklet(filteredBooklet, parseInt(this.value));
        });
        //akhir tampil nomor booklet kosong
        renderBooklet(booklet, 10);
    </script>
</body>
</html>