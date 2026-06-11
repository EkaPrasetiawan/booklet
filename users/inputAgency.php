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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://unpkg.com/feather-icons"></script>
    
    <!--bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.3.1/css/dataTables.bootstrap4.css"/>
    <link rel="stylesheet" href="../asset/style2.css">

    <title>Input Data Agency</title>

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
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                    <i data-feather="plus-circle"
                    style="margin-right: 0.5rem"></i>
                    Tambah
                    </button>
                </div>

                <div class="table-responsive">
                    <table id="dtAgency" class="table table-striped table-bordered m-2">
                        <thead>
                        <tr>
                            <th scope="col">NO</th>
                            <th scope="col">Kode Agency</th>
                            <th scope="col">Nama Agency</th>
                            <th scope="col">PIC</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        </thead>
                        <tbody style="color: black">
                            <?php
                                $no=1;
                                
                                $query=mysqli_query($konek,"SELECT * FROM agency WHERE deleted_at IS NULL");
                                while($data=mysqli_fetch_array($query))
                                {
                                ?> 
                                <tr>
                                    <td><?= $no;?></td>
                                    <td><?= $data["kdAgency"];?></td>
                                    <td><?= $data["name"];?></td>
                                    <td><?= $data["pic"];?></td>
                                    <td>
                                        <div class="d-flex flex-column flex-md-row">
                                            <a class="btn btn-primary mb-2 mb-md-0 mr-md-2" href="" data-toggle="modal" data-target="#updateData<?= $data["idagency"]; ?>">
                                                <i data-feather="edit"></i>
                                            </a>
                                            <a class="btn btn-danger" href="inputAgency.php?hapus=<?= $data["idagency"]; ?> &user=<?= $_SESSION['name']; ?>" 
                                            onclick="return confirm('Apakah anda Yakin ingin menghapus data ini ?');">
                                                <i data-feather="trash-2"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <!-- ... -->
                                <!-- Modal update data -->
                                <div class="modal fade" id="updateData<?= $data["idagency"]; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Update Data Agency</h5>
                                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                        <form action="" method="POST">
                                        <div class="modal-body text-dark">
                                            <div class="form-group">
                                            <input type="hidden" name="idagency" value="<?= $data['idagency']?>"></br>
                                            <label>Kode Agency</label>
                                            <input type="text" name="kdAgency" value="<?= $data['kdAgency']?>" class="form-control" Required/></br>
                                            <label>Nama Agency</label>
                                            <input type="text" name="namaAgency" value="<?= $data['name']?>" class="form-control" Required/></br>
                                            <label>Nama PIC</label>
                                            <input type="text" name="namaPic" value="<?= $data['pic']?>" class="form-control" Required/></br>
                                            <label>Nomor Telephone</label>
                                            <input type="tel" name="noTlp" value="<?= $data['noTlp']?>" class="form-control" Required/></br>
                                            <label>Email</label>
                                            <input type="email" name="email" value="<?= $data['email']?>" class="form-control" Required/></br>
                                            <label>Alamat</label>
                                            <textarea name="alamat" class="form-control" Required><?= $data['address']?></textarea></br>
                                            </div>
                                            <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" name="ubahA" class="btn btn-primary">update</button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                <!-- akhir modal update -->
                                <?php
                                $no++;
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Input Data Agency</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <!-- ... -->
                                <form action="" method="POST" onsubmit="return validateForm()">
                                    <div class="form-group row">
                                        <label for="kdAgency" class="col-sm-4 col-form-label">Kode Agency</label>
                                        <div class="col-sm-8">
                                        <input type="text" name="kdAgency" id="kdAgency" class="form-control" Required/></br>
                                        </div>
                                        <label for="namaAgency" class="col-sm-4 col-form-label">Nama Agency</label>
                                        <div class="col-sm-8">
                                        <input type="text" name="namaAgency" id="namaAgency" class="form-control" Required/></br>
                                        </div>
                                        <label for="namaPic" class="col-sm-4 col-form-label">Nama PIC</label>
                                        <div class="col-sm-8">
                                        <input type="text" name="namaPic" id="namaPic" class="form-control" Required/></br>
                                        </div>
                                        <label for="noTlp" class="col-sm-4 col-form-label">Nomor Telephone</label>
                                        <div class="col-sm-8">
                                        <input type="tel" name="noTlp" id="noTlp" class="form-control" pattern="[0-9]{10,13}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required /></br>
                                        </div>
                                        <label for="email" class="col-sm-4 col-form-label">Email</label>
                                        <div class="col-sm-8">
                                        <input type="text" name="email" id="email" class="form-control" required /></br>
                                        </div>
                                        <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                                        <div class="col-sm-8">
                                        <textarea name="alamat" id="alamat" class="form-control" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" name="tambah" class="btn btn-primary">Submit</button>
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
    <script>
        function validateForm() {
        const textRegex = /^[a-zA-Z0-9\s]+$/;        // Untuk nama, dll
        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; // Validasi email
        const alamatRegex = /^[a-zA-Z0-9.,\-_ \s]+$/;

        const fields = ['kdAgency', 'namaAgency', 'namaPic', 'noTlp'];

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

        const alamat = document.getElementById("alamat").value;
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
        document.getElementById("alamat").addEventListener("input", function (a) {
        const allowedChars = /^[a-zA-Z0-9@._\s-]*$/;
        if (!allowedChars.test(a.target.value)) {
            a.target.value = a.target.value.replace(/[^a-zA-Z0-9@._\s-]/g, "");
        }
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/2.3.1/js/dataTables.bootstrap4.js"></script>
    <script type="text/javascript">
        $('#dtAgency').DataTable({
            drawCallback: function () {
                feather.replace();
                }
        });
    </script>
</body>
</html>