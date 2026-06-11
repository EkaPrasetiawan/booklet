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
                    <div class="row mb-3 align-items-start">
                        <div class="btn"> 
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahVocher">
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
                                        <th>NO</th>
                                        <th>Nomor</th>
                                        <th>Jenis</th>
                                        <th>Penerima</th>
                                        <th>Jumlah</th>
                                        <th>Terpakai</th>
                                        <th>Pemohon</th>
                                        <th>Expired</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="listVocher"></tbody>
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
                    <div class="modal fade" id="tambahVocher" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Vocher</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="addVocher" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mb-3 row">
                                                    <label for="type" class="col-sm-4 col-form-label">Jenis Vocher</label>
                                                    <div class="col-sm-8">
                                                        <select class="custom-select" id="type" name="type" required>
                                                            <option value="">---Jenis Vocher---</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="number" class="col-sm-4 col-form-label">Nomor Vocher</label>
                                                    <div class="col-sm-8">
                                                        <div class="row">
                                                            <div class="col">
                                                                <input type="tel" class="form-control" id="numberSt" name="numberSt"
                                                                inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                                <!-- <small id="infoBooklet" class="form-text text-muted">6 digit no booklet</small> -->
                                                            </div>
                                                            <div class="col">
                                                                <input type="tel" class="form-control" id="numberNd" name="numberNd"
                                                                inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                            </div>
                                                        </div>
                                                        <div id="infoVoucher" class="mt-2">
                                                            <small class="text-muted">6 Digit Nomor Voucher</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="penerima" class="col-sm-4 col-form-label">Penerima</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" id="penerima" name="penerima" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="pemohon" class="col-sm-4 col-form-label">Pemohon</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" id="pemohon" name="pemohon" required>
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
                  <!-- Modal Update Vocher -->
                    <div class="modal fade" id="updateVocher" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Update Vocher</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="editVocher" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <input type="hidden" id="idVocher" name="idVocher">
                                                <div class="mb-3 row">
                                                    <label for="up_type" class="col-sm-4 col-form-label">Jenis Vocher</label>
                                                    <div class="col-sm-8">
                                                        <select class="custom-select" id="up_type" name="up_type" required>
                                                            <option value="">---Jenis Vocher---</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="number" class="col-sm-4 col-form-label">Nomor Vocher</label>
                                                    <div class="col-sm">
                                                        <input type="tel" class="form-control" id="up_numberSt" name="up_numberSt"
                                                        inputmode="numeric" maxlength="6" oninput="this.value=this.value.replace(/[^0-9]/g,'');" readonly>
                                                    </div>
                                                    <div class="col-sm">
                                                        <input type="tel" class="form-control" id="up_numberNd" name="up_numberNd"
                                                        inputmode="numeric" maxlength="6" oninput="this.value=this.value.replace(/[^0-9]/g,'');" readonly>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="penerima" class="col-sm-4 col-form-label">Penerima</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" id="up_penerima" name="up_penerima" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="pemohon" class="col-sm-4 col-form-label">Pemohon</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" id="up_pemohon" name="up_pemohon" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="expired" class="col-sm-4 col-form-label">Expired</label>
                                                    <div class="col-sm-8">
                                                        <input type="date" class="form-control" id="up_expired" name="up_expired" required>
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
        // Ambil data laporan dari PHP
        let vocher = <?= json_encode($vocher); ?>;
        let filteredData = [...vocher];
        let currentPage = 1;
        const lengthSelect = document.getElementById("lengthSelect");

        document.addEventListener("DOMContentLoaded", function () {
            const viewVocher = <?= json_encode($jenis ?? []); ?>;
            const pilihVocher = document.getElementById("type");

            pilihVocher.innerHTML = '<option value="">---Jenis Vocher---</option>';

            viewVocher.forEach(item => {
                const option = document.createElement('option');
                option.value = item.jenis;
                option.textContent = item.jenis;
                pilihVocher.appendChild(option);
            });

        });

        function renderTable(data, limit) {
            const tbody = document.getElementById("listVocher");
            let html ="";
            const start = (currentPage - 1) * limit;
            const end = start + limit;

            const slic = data.slice(start, end);
             slic.forEach((item, index) => {
                const tanggal = new Date(item.exp);
                const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
                const expired = tanggal.toLocaleDateString('id-ID', opsi);
                html += `
                    <tr>
                        <td class="text-center">${start + index + 1}</td>
                        <td>${item.no_awal} - ${item.no_akhir}</td>
                        <td>${item.vocher_head}</td>
                        <td>${item.penerima}</td>
                        <td>${item.total_vocher}</td>
                        <td>${item.terpakai}</td>
                        <td>${item.pemohon}</td>
                        <td>${expired}</td>
                        <td clss="text-center">
                            <button class="btn btn-sm btn-warning btnUpdateVocher" data-toggle="modal" data-target="#updateVocher"
                                data-id="${item.id}"
                                data-awal="${item.no_awal}"
                                data-akhir="${item.no_akhir}"
                                data-type="${item.vocher_head}"
                                data-penerima="${item.penerima}"
                                data-pemohon="${item.pemohon}"
                                data-exp="${item.exp}"
                                >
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

        $('#addVocher').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=tambah_vocher';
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

        const upType = document.getElementById("up_type");
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btnUpdateVocher') || e.target.closest('.btnUpdateVocher')) {
                const button = e.target.closest('.btnUpdateVocher');
                const id = button.getAttribute('data-id');
                const awal = button.getAttribute('data-awal');
                const akhir = button.getAttribute('data-akhir');
                const type = button.getAttribute('data-type');
                const penerima = button.getAttribute('data-penerima');
                const pemohon = button.getAttribute('data-pemohon');
                const exp = button.getAttribute('data-exp');

                document.getElementById("idVocher").value = id;
                document.getElementById("up_numberSt").value = awal;
                document.getElementById("up_numberNd").value = akhir;
                document.getElementById("up_type").value = type;
                document.getElementById("up_penerima").value = penerima;
                document.getElementById("up_pemohon").value = pemohon;
                document.getElementById("up_expired").value = exp;
                
                // Reset pilihan jenis
                upType.innerHTML = '<option value="">---Jenis Vocher---</option>';
                // Isi ulang pilihan jenis
                const viewVocher = <?= json_encode($jenis ?? []); ?>;
                viewVocher.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.jenis;
                    option.textContent = item.jenis;
                    upType.appendChild(option);
                });
                upType.value = type;
            }
        });

        $('#editVocher').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=update_vocher';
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

        let timer;
        $('#numberSt, #numberNd').on('input', function(){
            clearTimeout(timer);
            timer = setTimeout(() => {
                let numberSt = $('#numberSt').val();
                let numberNd = $('#numberNd').val();
                if(!numberSt || !numberNd) {
                    $('#infoVoucher').html('');
                    return;
                }
                if(parseInt(numberSt) > parseInt(numberNd)){
                    $('#infoVoucher').html(`
                    <div class="text-danger mt-2">
                        Nomor Awal Tidak Boleh Lebih Besar dari Nomor Akhir
                    </div>
                    `);
                    $('button[type="submit"]').prop('disabled', true);
                    return;
                } else {
                    $('#infoVoucher').html(''); // hapus pesan
                    $('button[type="submit"]').prop('disabled', false);
                }

                $.ajax({
                    url: '../asset/fungsi.php',
                    method: 'POST',
                    data: {
                        aksi: 'hitung_voucher2',
                        numberSt: numberSt,
                        numberNd: numberNd
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success'){
                            let html =`
                            <div class="alert alert-info mt-2 p-2">
                                <small>
                                    Total: <b>${res.total}</b>
                                </small>
                            </div>
                            `;
                            $('#infoVoucher').html(html);
                        } else {
                            $('#infoVoucher').html(`
                                <div class="text-danger mt-2">
                                    ${res.message}
                                </div>
                            `);
                        }
                    }
                }, 500);
            });
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        })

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
            filteredData = vocher.filter(item =>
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

        renderTable(vocher, 10);
    </script>
</body>
</html>