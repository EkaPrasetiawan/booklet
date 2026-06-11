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

require 'fungsi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // konversi jadi integer untuk keamanan

    // Query ambil data
    $stmt = $konek->prepare("SELECT * FROM agency_sales WHERE Employee_ID = ?");
    $stmt->bind_param("i", $id); // bind parameter untuk keamanan
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc(); // ambil data
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }

    $stmt->close();
} else {
    echo "ID tidak ditemukan di URL.";
    exit;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="../asset/style2.css">

    <!--bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.3.1/css/dataTables.bootstrap4.css"/>

    <title>Input Data Sales</title>

</head>
  <nav>
    <?php require '../asset/nav.php'; ?>
  </nav>
<body>
    <div class="container-fluid">
        <div class="row min-vh-100 justify-content-center align-items-start py-2">
            <div class="col-10 p-5">
                <!-- awal card -->
                <div class="card">
                    <div class="card-header">
                        Update Data Sales Booklet
                    </div>
                    <div class="card-body">
                        <form action="" id="formUpdateSales" method="POST" onsubmit="return validateForm()" autocomplete="off">
                            <div class="modal-body text-dark">
                            <div class="form-group row">
                                <input type="hidden" name="Employee_ID" value="<?= htmlspecialchars($data["Employee_ID"]) ?>">
                                <label for="namaSales" class="col-sm-4 col-form-label">Nama Sales</label>
                                <div class="col-sm-8">
                                <input type="text" name="namaSales" id="namaSales" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" Required/></br>
                                </div>
                                <label for="kdAgency" class="col-sm-4 col-form-label">Agency</label>
                                <div class="col-sm-8">
                                <select id="kdAgency" name="kdAgency" class="form-control" Required>
                                    <option><?= htmlspecialchars($data['kdAgency']) ?></option>
                                    <?php

                                    $kdagency = mysqli_query($konek, "SELECT * FROM agency WHERE deleted_at IS NULL");
                                    while($r=mysqli_fetch_array($kdagency)){
                                    echo $r['kdAgency'];

                                    ?>
                                    <option>
                                    <?= $r['kdAgency'] ?>
                                    </option>
                                    <?php
                                    }
                                    ?>
                                </select></br>
                                </div>
                                <label for="noTlp" class="col-sm-4 col-form-label">Nomor Telephone</label>
                                <div class="col-sm-8">
                                <input type="tel" name="noTlp" id="noTlp" class="form-control" value="<?= htmlspecialchars($data['noTlp']) ?>" pattern="[0-9]{10,13}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required /></br>
                                </div>
                                <label for="email" class="col-sm-4 col-form-label">Email</label>
                                <div class="col-sm-8">
                                <input type="text" name="email" id="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required /></br>
                                </div>
                                <label for="alamatS" class="col-sm-4 col-form-label">Alamat</label>
                                <div class="col-sm-8">
                                <textarea name="alamatS" id="alamatS" class="form-control" required><?= htmlspecialchars($data['alamat1']) ?></textarea></br>
                                </div>
                                <label for="password" class="col-sm-4 col-form-label">Password</label>
                                <div class="col-sm-8">
                                <input type="password" id="password" name="password" class="form-control" oninput="checkPasswordLength(); checkPasswordMatch();"/>
                                <small id="passwordHelp" style="color:red; display:none;">Password minimal 8 karakter</small></br>
                                </div>
                                <label for="password2" class="col-sm-4 col-form-label">Konfirmasi Password</label>
                                <div class="col-sm-8">
                                <input type="password" id="password2" name="password2" class="form-control" oninput="checkPasswordMatch();" onblur="showConfirmError();"/>
                                <small id="passwordHelp2" style="color:red; display:none;">Konfirmasi Password Tidak Sesuai</small></br></br>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" onclick="window.location.href='inputSales.php'">Cancel</button>
                                <button type="submit" name="ubahS" class="btn btn-primary">update</button>
                            </div>
                            </form>
                    </div>
                </div>
                <!-- akhir card -->
            </div>
        </div>
    </div>

    <script>
        function validateForm() {
        const textRegex = /^[a-zA-Z0-9\s]+$/;        // Untuk nama, dll
        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Validasi email
        const alamatRegex = /^[a-zA-Z0-9.,\-_ \s]+$/;

        const fields = ['namaSales', 'kdAgency', 'noTlp'];

        for (let field of fields) {
            const value = document.getElementById(field).value;
            if (!textRegex.test(value)) {
            alert("Field hanya boleh huruf, angka, dan spasi.");
            return false;
            }
        }

        const email = document.getElementById("email").value;
        if (!emailRegex.test(email)) {
            alert("Format email tidak valid.");
            return false;
        }

        const alamat = document.getElementById("alamatS").value;
        if (!alamatRegex.test(alamat)) {
            alert("Mohon hanaya gunakan simbol . - _");
            return false;
        }
        return true;
        }
    </script>
    <script>
        document.getElementById("email").addEventListener("input", function (e) {
        const allowedChars = /^[a-zA-Z0-9@._-]*$/;
        if (!allowedChars.test(e.target.value)) {
            e.target.value = e.target.value.replace(/[^a-zA-Z0-9@._-]/g, "");
        }
        });
    </script>
    <script>
        document.getElementById("alamatS").addEventListener("input", function (a) {
        const allowedChars = /^[a-zA-Z0-9@./_\s-]*$/;
        if (!allowedChars.test(a.target.value)) {
            a.target.value = a.target.value.replace(/[^a-zA-Z0-9@._\s-]/g, "");
        }
        });
    </script>
    <script>
        function checkPasswordLength() {
        const password = document.getElementById("password");
        const passwordHelp = document.getElementById("passwordHelp");

        if (password.value.length > 0 && password.value.length < 8) {
            passwordHelp.style.display = "inline";
        } else {
            passwordHelp.style.display = "none";
        }
        }

        function checkPasswordMatch() {
        const password = document.getElementById("password");
        const password2 = document.getElementById("password2");
        const passwordHelp2 = document.getElementById("passwordHelp2");

        if (password2.value.length > 8 && password.value !== password2.value) {
            passwordHelp2.style.display = "inline";
        } else {
            passwordHelp2.style.display = "none";
        }
        }

        // Saat selesai mengetik konfirmasi password (blur)
        function showConfirmError() {
        const password = document.getElementById("password");
        const password2 = document.getElementById("password2");
        const passwordHelp2 = document.getElementById("passwordHelp2");

        if (password.value !== password2.value) {
            passwordHelp2.style.display = "inline";
        } else {
            passwordHelp2.style.display = "none";
        }
        }

        // Validasi akhir saat submit
        document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById("formUpdateSales");
        form.addEventListener("submit", function (e) {
            const password = document.getElementById("password");
            const password2 = document.getElementById("password2");
            const passwordHelp = document.getElementById("passwordHelp");
            const passwordHelp2 = document.getElementById("passwordHelp2");

            if (password.value || password2.value) {
            if (password.value.length < 8) {
                e.preventDefault();
                passwordHelp.style.display = "inline";
                password.focus();
                return;
            }

            if (password.value !== password2.value) {
                e.preventDefault();
                passwordHelp2.style.display = "inline";
                password2.focus();
                return;
            }
            }
        });
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.bootstrap4.js"></script>
    <script type="text/javascript">
      $('#dtAgency').DataTable();
    </script>
    <script>
      feather.replace();
    </script>
</body>
</html>