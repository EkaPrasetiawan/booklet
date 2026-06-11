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

$tampilData = viewPengambilan($konek);
$newKode = getKodeBooklet($konek);
$karyawan = getEmploye($konek);
$agency = getAgency($konek);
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
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#bookletTake">
                            <i data-feather="external-link"></i> Take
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
                                        <th>Marketing</th>
                                        <th>Nomor pengambilan</th>
                                        <th>Expired</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal Pengambilan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="pengambilan"></tbody>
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
                    <div class="modal fade" id="bookletTake" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Vocher</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="takeBooklet" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mb-3 row">
                                                    <label for="type" class="col-sm-4 col-form-label">Kode</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" id="kdAmbil" name="kdAmbil" value="<?= $newKode; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="instansi" class="col-sm-4 col-form-label">Instansi</label>
                                                    <div class="col-sm-8">
                                                        <select class="custom-select" id="instansi" name="instansi" required>
                                                            <option value="">---Instansi---</option>
                                                            <option value="Agency">Agency</option>
                                                            <option value="Internal">Internal</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="marketing" class="col-sm-4 col-form-label">Marketing</label>
                                                    <div class="col-sm-8">
                                                        <select class="custom-select" id="marketing" name="marketing" required>
                                                            <option value="">---Marketing---</option>
                                                        </select>
                                                    </div>
                                                    <input type="hidden" class="form-control" id="key" name="key">
                                                </div>
                                                <div class="mb-3 row">
                                                    <label for="number" class="col-sm-4 col-form-label">Nomor Booklet</label>
                                                    <div class="col-sm-8">
                                                        <div class="row">
                                                            <div class="col">
                                                                <input type="tel" class="form-control" id="numberSt" name="numberSt"
                                                                inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                                <!-- <small id="infoBooklet" class="form-text text-muted">6 digit no booklet</small> -->
                                                            </div>
                                                            <div class="col">
                                                                <input type="tel" class="form-control" id="numberEnd" name="numberEnd"
                                                                inputmode="numeric" maxlength="6" pattern="\d{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                                                            </div>
                                                        </div>
                                                        <div id="infoBooklet" class="mt-2">
                                                            <small class="text-muted">6 digit no booklet</small>
                                                        </div>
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
                  <!-- Modal Print Bukti Pengambilan Booklet-->
                    <div class="modal fade" id="printBooklet" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Print Bukti Pengmbilan Booklet</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <form id="formPrintBooklet" method="POST" autocomplete="off">
                                    <div class="modal-body">
                                        <div class="card">
                                            <div class="card-body">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" id="btnPrint" name="btnPrint" class="btn btn-primary">Print</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- akhir modal bukti pengambilan booklet-->
                </div>
            </div>
            <div class="card shadow-sm mt-5">
                <div class="card-body">
                    <h5>Nomor Booklet Tersedia</h5><br>
                    <div class="table-wrapper mx-auto">
                        <!-- Top Control -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center mb-2 mb-md-0">
                                <label class="mr-2 mb-0">Tampilkan</label>
                                <select id="lengthSelect2" class="form-control form-control-sm w-auto">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="100">100</option>
                                </select>
                                <span class="ml-2">data</span>
                            </div>
                            <input type="text" id="searchInput2"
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
                                <ul class="pagination pagination-sm mb-0" id="pagination2"></ul>
                            </nav>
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
        let ambil = <?= json_encode($tampilData ?? []); ?>;
        let filteredData = [...ambil];
        let currentPage = 1;
        const lengthSelect = document.getElementById("lengthSelect");
        
        function renderTable(data, limit) {
            const tbody = document.getElementById("pengambilan");
            let html ="";
            const start = (currentPage - 1) * limit;
            const end = start + limit;

            const slic = data.slice(start, end);
             slic.forEach((item, index) => {
                const tanggal = new Date(item.berlaku.replace(' ', 'T'));
                const tgl_ambil = new Date(item.tgl_pengambilan.replace(' ', 'T'));
                const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
                const expired = tanggal.toLocaleDateString('id-ID', opsi);
                const tglTake = tgl_ambil.toLocaleDateString('id-ID', opsi);
                html += `
                    <tr>
                        <td class="text-center">${start + index + 1}</td>
                        <td>${item.marketing_id}</td>
                        <td>${item.journal_number}</td>
                        <td>${expired}</td>
                        <td>${item.total}</td>
                        <td>${tglTake}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning btnPrintBooklet" data-toggle="modal" data-target="#printBooklet"
                                data-kode="${item.journal_number}"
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
        
        const karyawanData = <?= json_encode(getEmploye($konek)); ?>;
        const agencyData   = <?= json_encode(getAgency($konek)); ?>;
        const instansi = document.getElementById('instansi');
        const marketing = document.getElementById('marketing');
        const keyInput = document.getElementById('key');
        const modalEl = document.getElementById('bookletTake');
        
        // Saat modal dibuka → reset dropdown
        modalEl.addEventListener('show.bs.modal', function () {
            instansi.value = '';
            marketing.innerHTML = '<option value="">---Marketing---</option>';
            keyInput.value = '';
        });

        // Event pilih instansi
        instansi.addEventListener('change', function () {
            const selectedType = this.value;
            marketing.innerHTML = '<option value="">---Marketing---</option>';
            keyInput.value = '';

            let dataSource = [];
            if (selectedType === 'Internal') {
                dataSource = karyawanData;
                keyInput.value = 'WK';
            } else if (selectedType === 'Agency') {
                dataSource = agencyData;
            }

            if (dataSource.length > 0) {
                const fragment = document.createDocumentFragment();
                dataSource.forEach((item) => {
                    const option = document.createElement("option");

                    if (selectedType === 'Internal') {
                        option.value = item.Employee_ID +' '+ item.name;
                        option.textContent = item.Employee_ID +' '+ item.name;
                    } else if (selectedType === 'Agency') {
                        option.value = 0 + item.idagency  +' '+ item.name;
                        option.textContent = 0 + item.idagency  +' '+ item.name;
                        option.dataset.pic = item.pic;
                    }

                    fragment.appendChild(option);
                });

                marketing.appendChild(fragment);
            }
        });
        // saat marketing dipilih
        marketing.addEventListener('change', function () {
            const selectedType = instansi.value;
            if (selectedType === 'Agency') {
                const selectedOption = this.options[this.selectedIndex];
                // ambil dari data attribute, bukan value
                keyInput.value = selectedOption.dataset.pic || '';
            }
        });
        
        $('#takeBooklet').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize()+'&aksi=ambil_booklet';
            console.log("data dikirim ", formData);
            if (!instansi.value || !marketing.value) {
                $('button[type="submit"]').prop('disabled', true);
            } else {
                $('button[type="submit"]').prop('disabled', false);
            }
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
                            text: res.message,
                            icon: 'error'
                        });
                        return;
                    }
                    if (response.status === 'success') {
                        let pesan = `Berhasil Menambah ${response.updated} data`;
                        if (response.bentrok && response.bentrok.length > 0) {
                            pesan += `<br><br><b>Nomor dilewati:</b><br>${response.bentrok.join(', ')}`;
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            html: pesan
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: response.message,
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
        
        let printData;
        $(document).on('click', '.btnPrintBooklet', function() {

            let kode = $(this).data('kode');
            $.ajax({
                url: '../asset/fungsi.php',
                method: 'POST',
                data: {
                    aksi: 'get_booklet_range',
                    kode: kode
                },
                dataType: 'json',
                success: function(res) {

                    if (res.status === 'success') {
                        printData = res;

                        let rangeHtml = `<div>`;
                        res.ranges.forEach(r => {
                            rangeHtml += `
                                <div class="mb-1">
                                    ${r[0]} - ${r[1]}
                                </div>
                            `;
                        });
                        rangeHtml += `</div>`;
                        const tgl = new Date(res.tanggal);
                        const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
                        const ambil = tgl.toLocaleDateString('id-ID', opsi);
                        
                        let html = `
                            <div class="container-fluid">
                                <div class="mb-2">
                                    <strong>Nomor Pengambilan :</strong>
                                    <span> ${res.kode}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>PIC :</strong>
                                    <span> ${res.marketing}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>Tanggal :</strong>
                                    <span> ${ambil}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>Nomor Booklet</strong><br>
                                    ${rangeHtml}
                                </div>
                            </div>
                        `;
                        $('#printBooklet .card-body').html(html);
                    }
                }
            });
        });
        
        //tampil nomor booklet kosong
        let booklet = <?= json_encode($viewBooklet); ?>;
        let filteredBooklet = [...booklet];
        let currentPage2 = 1;

        function renderBooklet(data, limit) {
            const tbody = document.getElementById("tampil_booklet");
            let html = "";

            const perRow = 10;
            const perPage = limit * perRow;
            const start = (currentPage2 - 1) * perPage;
            const end = start + perPage;

            const slice = data.slice(start, end);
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
            renderPagination2(data.length, perPage);
        }
        
        function renderPagination2(totalData, perPage) {
            const pagination = document.getElementById("pagination2");
            pagination.innerHTML = "";

            const totalPages = Math.ceil(totalData / perPage);

            for (let i = 1; i <= totalPages; i++) {
                pagination.innerHTML += `
                    <li class="page-item ${i === currentPage2 ? 'active' : ''}">
                        <button class="page-link" onclick="changePage2(${i})">${i}</button>
                    </li>
                `;
            }
        }

        function changePage2(page) {
            currentPage2 = page;
            renderBooklet(filteredBooklet, parseInt(lengthSelect2.value));
        }
        
        document.getElementById("searchInput2").addEventListener("input", function () {
            const keyword = this.value.toLowerCase();

            filteredBooklet = booklet.filter(item =>
                item.booklet_no.toLowerCase().includes(keyword)
            );

            currentPage2 = 1;
            renderBooklet(filteredBooklet, parseInt(lengthSelect2.value));
        });

        document.getElementById("lengthSelect2").addEventListener("change", function () {
            currentPage2 = 1;
            renderBooklet(filteredBooklet, parseInt(this.value));
        });
        //akhir tampil nomor booklet kosong

        document.getElementById("btnPrint").addEventListener("click", function () {
            if(!printData || !printData.kode){
                Swal.fire({
                    icon: 'error',
                    title: 'error',
                    text:"Data belum dimuat"
                });
                return;
            }

            //format tanggal
            const tgl = new Date(printData.tanggal);
            const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
            const tanggal = tgl.toLocaleDateString('id-ID', opsi);

            //format rage to string
            let ranges = '';
            printData.ranges.forEach(r => {
                ranges = printData.ranges.map(r => `${r[0]} - ${r[1]}`).join(', ');
            });

            let data = {
                kode_pengambilan: printData.kode,
                tanggal_pengambilan: tanggal,
                pic: printData.marketing,
                nomor_booklet: ranges,
                total: printData.total
            };

            let form = document.createElement("form");
            form.method = "POST";
            form.action = "printBukti.php";
            form.target = "_blank";

            for (let key in data){
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = key;
                input.value = data[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);

        });

        let timer;
        $('#numberSt, #numberEnd').on('input', function() {
            clearTimeout(timer);
            timer = setTimeout(() => {
                let numberSt = $('#numberSt').val();
                let numberEnd = $('#numberEnd').val();
                if (!numberSt || !numberEnd) {
                    $('#infoBooklet').html('');
                    return;
                }

                //VALIDASI RANGE (BONUS 2) button disable
                if (parseInt(numberSt) > parseInt(numberEnd)) {
                    $('#infoBooklet').html(`
                        <div class="text-danger mt-2">
                            Nomor awal tidak boleh lebih besar dari nomor akhir
                        </div>
                    `);
                    $('button[type="submit"]').prop('disabled', true);
                    return;
                } else {
                    $('#infoBooklet').html(''); // hapus pesan
                    $('button[type="submit"]').prop('disabled', false);
                }

                $.ajax({
                    url: '../asset/fungsi.php',
                    method: 'POST',
                    data: {
                        aksi: 'hitung_booklet',
                        numberSt: numberSt,
                        numberEnd: numberEnd
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            let html = `
                                <div class="alert alert-info mt-2 p-2">
                                    <small>
                                        Total: <b>${res.total}</b> |
                                        Tersedia: <b>${res.tersedia}</b> |
                                        Terpakai: <b>${res.terpakai}</b>
                                    </small>
                                </div>
                            `;
                            // warning kalau ada yang sudah terpakai
                            if (res.terpakai > 0) {
                                html += `
                                    <div class="text-warning">
                                        Sebagian nomor sudah digunakan
                                    </div>
                                `;
                            }
                            $('#infoBooklet').html(html);
                        } else {
                            $('#infoBooklet').html(`
                                <div class="text-danger mt-2">
                                    ${res.message}
                                </div>
                            `);
                        }
                    }
                });

            }, 500); // delay 500ms
        });
        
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
            filteredData = ambil.filter(item =>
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

        renderTable(ambil, 10);
        renderBooklet(booklet, 10);
    </script>
</body>
</html>