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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Booklet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="../asset/style2.css">
    
    <!--bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.3.1/css/dataTables.bootstrap4.css"/>

</head>
<nav>
    <?php require '../asset/nav.php'; ?>
</nav>
<body>
    <div class="container-fluid">
        <div class="row justify-content-md-center">
            <div class="col-sm-10 mx-auto p-3">
                <div class="button1" style="margin-bottom: 1rem;">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahCustomer">
                    <i data-feather="plus-circle"
                    style="margin-right: 0.5rem"></i>
                    Tambah
                    </button>
                </div>
                <div class="table-responsive">
                    <table id="dtCustomer" class="table table-striped table-bordered m-2">
                        <thead>
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">Nomor Booklet</th>
                            <th scope="col">Nama Customer</th>
                            <th scope="col">Nomor Telephone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Sales</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="pegunjung" style="color: black">
                        <?php
                            $no=1;
                            $query=mysqli_query($konek,"SELECT * FROM booklet WHERE namaPembeli IS NOT NULL AND noTlp IS NOT NULL AND vendor_name ='wk' ORDER BY tgl_jual DESC");
                            while($data=mysqli_fetch_array($query))
                            {
                                ?> 
                            <tr>
                            <td><?= $no;?></td>
                            <td><?= $data["booklet_no"];?></td>
                            <td><?= $data["namaPembeli"];?></td>
                            <td><?= $data["noTlp"];?></td>
                            <td><?= $data["email"];?></td>
                            <td><?= substr($data["marketing_id"],7);?></td>
                            <td>
                                <a class="btn btn-primary"  href="" data-toggle="modal" data-target="#updateData<?= $data["idbooklet"]; ?>"><i data-feather="edit"></i></a>
                                <!-- <a class="btn btn-info" href="" data-toggle="modal" data-target="#lihatData "><i data-feather="eye"></i></a> -->
                                <!-- <a class="btn btn-danger" href="inputAgency.php?hapus= " onclick = " -->
                                <!-- return confirm ('Apakah anda Yakin ingin menghapus data ini ?');"><i data-feather="trash-2"></i></a> -->
                            </td>
                            </tr>
                            <!-- ... -->
                            <!-- Modal update data -->
                            <div class="modal fade" id="updateData<?= $data["idbooklet"]; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Update Data Customer</h5>
                                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                    <form action="" method="POST" autocomplete="off">
                                    <div class="modal-body text-dark">
                                        
                                        <div class="form-group">
                                        <input type="hidden" name="idbooklet" value="<?= htmlspecialchars($data['idbooklet']) ?>"></br>
                                        <label>Nomor karyawan</label>
                                        <input type="text" name="marketing" value="<?= htmlspecialchars(substr($data['marketing_id'], 7)) ?>" class="form-control" readonly/></br>
                                        <label>Nomor Booklet</label>
                                        <input type="text" name="noBooklet" value="<?= htmlspecialchars($data['booklet_no']) ?>" class="form-control" readonly/></br>
                                        <label>Nama Customer</label>
                                        <input type="text" name="namaPembeli" value="<?= htmlspecialchars($data['namaPembeli']) ?>" class="form-control" Required/></br>
                                        <label>Nomor Telephone</label>
                                        <input type="tel" name="noTlp" value="<?= htmlspecialchars($data['noTlp']) ?>" class="form-control" Required/></br>
                                        <label>Email</label>
                                        <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" class="form-control"/></br>
                                        </div>
    
                                        <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" name="updateC" class="btn btn-primary">update</button>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- akhir modal update -->
                            <!-- ... -->
                            <?php
                            $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                    <!-- Modal Tambah data-->
                    <div class="modal fade" id="tambahCustomer" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Input Data Customer</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <!-- ... -->
                                    <form action="" method="POST" onsubmit="return validateForm()" autocomplete="off">
                                        <div class="form-group row">
                                            <label for="karyawan" class="col-sm-4 col-form-label">Nama Karyawan</label>
                                            <div class="col-sm-8">
                                            <select id="karyawan" name="karyawan" class="form-control" Required>
                                                <option value="---Nama karyawan---"></option>
                                                <?php
    
                                                $karyawan = mysqli_query($konek, "SELECT marketing_id FROM booklet WHERE vendor_name = 'wk' GROUP BY marketing_id");
                                                while($r=mysqli_fetch_array($karyawan)){
                                                echo $r['marketing_id'];
    
                                                ?>
                                                <option>
                                                <?= $r['marketing_id'] ?>
                                                </option>
                                                <?php
                                                }
                                                ?>
                                            </select></br>
                                            </div>
                                            <label for="noBooklet" class="col-sm-4 col-form-label">Nomor Booklet</label>
                                            <div class="col-sm-8">
                                            <input type="text" name="noBooklet" id="noBooklet" class="form-control"
                                            pattern="^\d{6}$" maxlength="6" inputmode="numeric" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6); if(this.value.length === 6) cekBooklet('add');" /><br>
                                            </div>
                                            <label for="namaPembeli" class="col-sm-4 col-form-label">Nama Customer</label>
                                            <div class="col-sm-8">
                                            <input type="text" name="namaPembeli" id="namaPembeli" class="form-control" required /><br>
                                            </div>
                                            <label for="noTlp" class="col-sm-4 col-form-label">Nomor Telephone</label>
                                            <div class="col-sm-8">
                                            <input type="tel" name="noTlp" id="noTlp" class="form-control" pattern="[0-9]{10,13}" inputmode="numeric" required oninput="this.value=this.value.replace(/[^0-9]/g,'');" /><br>
                                            </div>
                                            <label for="email" class="col-sm-4 col-form-label">Email</label>
                                            <div class="col-sm-8">
                                            <input type="email" name="email" id="email" class="form-control" oninput="this.value=this.value.replace(/[^a-zA-Z0-9@._-]/g, '');" /><br>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" name="tambahC" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    <!-- ... -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.bootstrap4.js"></script>
    <script type="text/javascript">
        $('#dtCustomer').DataTable({
            drawCallback: function () {
                feather.replace();
                }
        });
    </script>
    <script>
        function cekBooklet(action = 'add') {
            const noBooklet = document.getElementById("noBooklet").value;
            const karyawan = document.getElementById("karyawan").value;

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "internal.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    const response = xhr.responseText.trim();
                    const disableFields = (state) => {
                        document.getElementById("namaPembeli").disabled = state;
                        document.getElementById("noTlp").disabled = state;
                        document.getElementById("email").disabled = state;
                    };

                    // Jika karyawan belum dipilih
                    if (!karyawan || karyawan === "---Nama karyawan---") {
                        alert("⚠️ Silakan pilih karyawan terlebih dahulu.");
                        disableFields(true);
                        return;
                    }
                    if (noBooklet.length !== 6) {
                        disableFields(true);
                        return;
                    }

                    switch (response) {
                        case "digunakan":
                            alert("Nomor booklet sudah digunakan!");
                            disableFields(true);
                            break;
                        case "tidak":
                            alert("nomor booklet tidak terdaftar pada karyawan yang dipilih!");
                            disableFields(true);
                            break;
                        case "kosong":
                            alert("Nomor booklet tidak ditemukan!");
                            disableFields(true);
                            break;
                        case "belum":
                            disableFields(false); // valid
                            break;
                        default:
                            alert("Terjadi kesalahan tak terduga.");
                            disableFields(true);
                            break;
                    }
                }
            };
            xhr.send("cek_Booklet=" + encodeURIComponent(noBooklet) + "&marketing_id=" + encodeURIComponent(karyawan));
        }

        function validateForm() {
        const textRegex = /^[a-zA-Z0-9\s]+$/;        // Untuk nama, dll
        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Validasi email

        const fields = ['noBooklet', 'namaPembeli', 'noTlp'];
        for (let field of fields) {
            const value = document.getElementById(field).value;
            if (!textRegex.test(value)) {
            alert("Field hanya boleh huruf, angka, dan spasi.");
            return false;
            }
        }

        const emailField = document.getElementById("email");
        const email = emailField.value.trim();

        // Hanya validasi jika email tidak kosong
        if (email !== "" && !emailRegex.test(email)) {
            alert("Format email tidak valid.");
            emailField.focus();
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
</body>
</html>