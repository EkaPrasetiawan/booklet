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
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajement Tiket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>
    <!-- canvas ss -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <link rel="stylesheet" href="../asset/style.css">
    <link rel="stylesheet" href="../asset/str.css">
</head>
  <nav>
    <?php require 'nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <div class="row min-vh-100 justify-content-center align-items-start py-5">
            <div class="col-md-4 t-5">
                <div class="card">
                    <img src="../asset/logo1.png" alt="">
                    <h3 class="text-center mb-4">Closing Voucher</h3>
                    <div class="card-body" style="margin-top: 15px">
                        <form id="formCek" autocomplete="off">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Cek</button>
                        </form>
                        <div id="hasilC" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      feather.replace();
    </script>
    <script>
        document.getElementById("formCek").addEventListener("submit", function(e){
            e.preventDefault();
            const tanggal = document.getElementById("tanggal").value;

            fetch("../asset/fungsi.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "aksi=cek_closing&tanggal=" + tanggal
            })
            .then(res => res.json())
            .then(res => {
                let html = "";
                if(!res.data ||res.data.length === 0){
                    html = `<div class="alert alert-warning">
                                Tidak ada data pada tanggal tersebut
                            </div>`;
                }else{
                    const bulan=[
                        "Januari","Februari","Maret","April","Mei","Juni",
                        "Juli","Agustus","September","Oktober","November","Desember"
                    ];
                    // const tgl=new Date(tanggal);
                    // const tglText=tgl.getDate()+" "+bulan[tgl.getMonth()]+" "+tgl.getFullYear();
                    const now = new Date(tanggal);

                    const jam = new Date().getHours().toString().padStart(2,'0');
                    const menit = new Date().getMinutes().toString().padStart(2,'0');
                    const tglText =
                    now.getDate()+" "+
                    bulan[now.getMonth()]+" "+
                    now.getFullYear()+" "+
                    jam+":"+menit;
                    const loginUser = "<?= $_SESSION['name']; ?>";

                    let total=0;
                    let content = "";

                    res.data.forEach(row=>{
                        total += parseInt(row.terpakai);
                        content += `
                            <div class="line-nama">${row.vocher_name}</div>
                            <div class="line-jenis">
                                <span>${row.jenis}</span>
                                <span>${row.terpakai}</span>
                            </div>
                        `;
                    });
                    html = `
                        <div class="closing-report" id="closingReport">

                            <div class="closing-header">
                                <img src="../asset/logo1.png" class="closing-logo">
                                <div class="closing-title">CLOSING VOUCHER</div>
                            </div>

                            <div class="closing-date">
                                ${tglText}
                                <div>User: ${loginUser}</div>
                            </div>

                            <div class="divider"></div>

                            <div class="line-header">
                                <span>Voucher Type</span>
                                <span>Terpakai</span>
                            </div>

                            <div class="divider"></div>

                            ${content}

                            <div class="divider"></div>

                            <div class="line-total">
                                <span>TOTAL</span>
                                <span>${total}</span>
                            </div>

                        </div>

                        <button class="btn btn-success mt-3 w-100" id="btnScreenshot">
                            Simpan
                        </button>
                    `;
                    }
                document.getElementById("hasilC").innerHTML=html;
            });

        });

        document.addEventListener("click", function(e){
            if(e.target && e.target.id === "btnScreenshot"){
                const area = document.getElementById("closingReport");

                if(!area){
                    alert("Area laporan tidak ditemukan");
                    return;
                }

                html2canvas(area,{
                    scale:3
                }).then(canvas => {

                    const link = document.createElement("a");
                    link.download = "closing-voucher.png";
                    link.href = canvas.toDataURL("image/png");
                    link.click();

                });

            }

        });
    </script>
</body>
</html>