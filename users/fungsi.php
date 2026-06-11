<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');
require '../asset/koneksi.php';

function sanitize_text($input) {
    return preg_replace("/[^a-zA-Z0-9\s]/", "", $input);
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Proses tambah data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["tambah"])) {
    $kdAgency   = sanitize_text($_POST['kdAgency']);
    $namaAgency = sanitize_text($_POST['namaAgency']);
    $namaPic    = sanitize_text($_POST['namaPic']);
    $noTlp      = sanitize_text($_POST['noTlp']);
    $alamat     = sanitize_text($_POST['alamat']);
    $email      = $_POST['email'];

    if (!validate_email($email)) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='';</script>";
        exit;
    }

    $stmt = $konek->prepare("INSERT INTO agency (kdAgency, name, pic, noTlp, email, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $kdAgency, $namaAgency, $namaPic, $noTlp, $email, $alamat);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Data berhasil ditambahkan'); window.location.href='';</script>";
    exit;
}

// Proses update data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ubahA"])) {
    $id         = $_POST["idagency"];
    $kdAgency   = sanitize_text($_POST['kdAgency']);
    $namaAgency = sanitize_text($_POST['namaAgency']);
    $namaPic    = sanitize_text($_POST['namaPic']);
    $noTlp      = sanitize_text($_POST['noTlp']);
    $alamat     = sanitize_text($_POST['alamat']);
    $email      = $_POST['email'];

    if (!validate_email($email)) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='';</script>";
        exit;
    }

    $stmt = $konek->prepare("UPDATE agency SET kdagency=?, name=?, pic=?, noTlp=?, email=?, address=? WHERE idagency=?");
    $stmt->bind_param("ssssssi", $kdAgency, $namaAgency, $namaPic, $noTlp, $email, $alamat, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diubah'); window.location.href='';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data'); window.location.href='';</script>";
    }

    $stmt->close();
}

// Proses tambah data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["tambahS"])) {
    $namaSales  = sanitize_text($_POST['namaSales']);
    $kdAgency   = sanitize_text($_POST['kdAgency']);
    $noTlp      = sanitize_text($_POST['noTlp']);
    $alamat     = sanitize_text($_POST['alamat']);
    $email      = $_POST['email'];
    $password   = $_POST["password"];
    $password2  = $_POST["password2"];

    // Cek apakah nama sudah terdaftar
    $stmt = $konek->prepare("SELECT name FROM agency_sales WHERE name = ?");
    $stmt->bind_param("s", $namaSales);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "<script>alert('Username Sudah Terdaftar!');</script>";
        return false;
    }

    // Cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>alert('Konfirmasi Password Tidak Sesuai'); window.location.href='inputSales.php';</script>";
        return false;
    }

    // Enkripsi password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    if (!validate_email($email)) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='inputSales.php';</script>";
        exit;
    }

    $stmt = $konek->prepare("INSERT INTO agency_sales (name, alamat1, kdAgency, noTlp, email, pwd) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $namaSales, $alamat, $kdAgency, $noTlp, $email, $passwordHash);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Data berhasil ditambahkan'); window.location.href='inputSales.php';</script>";
    exit;
}


//fungsi ubah data sales
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ubahS"])) {
    $id         = intval($_POST["Employee_ID"]);
    $namaSales  = sanitize_text($_POST['namaSales']);
    $kdAgency   = sanitize_text($_POST['kdAgency']);
    $noTlp      = sanitize_text($_POST['noTlp']);
    $alamat     = sanitize_text($_POST['alamatS']);
    $email      = $_POST['email'];
    $password   = $_POST["password"];
    $password2  = $_POST["password2"];

    if (!validate_email($email)) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='updateSales.php?id=$id';</script>";
        exit;
    }

    // Ambil data lama
    $query = $konek->prepare("SELECT name, kdAgency, noTlp, email, alamat1, pwd FROM agency_sales WHERE Employee_ID = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $query->bind_result($old_name, $old_kdAgency, $old_noTlp, $old_email, $old_alamat, $old_pwd);
    $query->fetch();
    $query->close();

    // Gunakan alamat lama jika kosong
    if (empty($alamat)) {
        $alamat = $alamatLama;
    }

    // Gunakan password lama jika field password kosong
    if (empty($password) && empty($password2)) {
        // UPDATE tanpa ubah password
        $stmt = $konek->prepare("UPDATE agency_sales SET name=?, kdAgency=?, noTlp=?, email=?, alamat1=? WHERE Employee_ID=?");
        $stmt->bind_param("sssssi", $namaSales, $kdAgency, $noTlp, $email, $alamat, $id);
    } else {
        // Validasi password jika diisi
        if ($password !== $password2) {
            echo "<script>alert('Konfirmasi Password Tidak Sesuai'); window.location.href='updateSales.php?id=$id';</script>";
            return false;
        }

        if (strlen($password) < 8) {
            echo "<script>alert('Password minimal 8 karakter'); window.location.href='updateSales.php?id=$id';</script>";
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // UPDATE dengan password baru
        $stmt = $konek->prepare("UPDATE agency_sales SET name=?, alamat1=?, kdAgency=?, noTlp=?, email=?, pwd=? WHERE Employee_ID=?");
        $stmt->bind_param("ssssssi", $namaSales, $alamat, $kdAgency, $noTlp, $email, $passwordHash, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data berhasil diubah'); window.location.href='inputSales.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal mengubah data'); window.location.href='updateSales.php?id=$id';</script>";
    }

    $stmt->close();
}


if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $deleted_by = $_GET['user'];
    $stmt = $konek->prepare("UPDATE agency SET deleted_at = NOW(), deleted_by = ? WHERE idagency = ?");
    $stmt->bind_param("si", $deleted_by, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data berhasil ditandai terhapus'); window.location.href='inputAgency.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menghapus data'); window.location.href='inputAgency.php';</script>";
    }

    $stmt->close();
}

if (isset($_GET['hapusS'])) {
    $id = intval($_GET['hapusS']);
    $deleted_by = htmlspecialchars($_SESSION['name']);
    $stmt = $konek->prepare("UPDATE agency_sales SET deleted_at = NOW(), deleted_by = ? WHERE Employee_ID = ?");
    $stmt->bind_param("si", $deleted_by, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data berhasil ditandai terhapus'); window.location.href='inputSales.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menghapus data'); window.location.href='inputSales.php';</script>";
    }

    $stmt->close();
}

//Tambah data Customer Internal
// === CEK AJAX: validasi nomor booklet ===
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cek_Booklet'])) {
    $noBooklet = $_POST['cek_Booklet'];
    $marketing = $_POST['marketing_id'];

    $stmt = $konek->prepare("SELECT marketing_id, namaPembeli, noTlp, email, vendor_name FROM booklet WHERE booklet_no = ?");
    $stmt->bind_param("s", $noBooklet);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (!empty($row['namaPembeli']) && !empty($row['noTlp']) && !empty($row['email'])) {
            echo "digunakan";
        } elseif (strtolower(trim($row['marketing_id'])) !== strtolower(trim($marketing))) {
            echo "tidak";
        } else {
            echo "belum"; // booklet valid dan bisa digunakan
        }
    } else {
        echo "kosong"; // tidak ditemukan sama sekali
    }
    exit;
}

// === PROSES FORM ===
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['tambahC']) && !isset($_POST['cek_Booklet'])) {

    function validate_emails($email) {
        $email = trim($email);
        if (empty($email)) {
            // Jika email kosong, isi dengan default
            return 'admin@waterkingdom.id';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        } else {
            return false; // Format email salah
        }
    }

    $tanggal      = date("Y-m-d H:i:s");
    $noBooklet    = sanitize_text($_POST['noBooklet']);
    $namaPembeli  = sanitize_text($_POST['namaPembeli']);
    $noTlp        = sanitize_text($_POST['noTlp']);
    $emailInput   = $_POST['email'] ?? '';
    $email        = validate_emails($emailInput);

    if ($email === false) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='internal.php';</script>";
        exit;
    }

    // Cek apakah booklet sudah dipakai
    $cek = $konek->prepare("SELECT 1 FROM booklet WHERE booklet_no = ? AND namaPembeli != '' AND noTlp != '' AND email != ''");
    $cek->bind_param("s", $noBooklet);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        echo "<script>alert('❌ Nomor booklet sudah digunakan!'); window.location.href='internal.php';</script>";
        exit;
    }

    // Simpan/update data
    $stmt = $konek->prepare("UPDATE booklet SET namaPembeli = ?, noTlp = ?, email = ?, tgl_jual = ? WHERE booklet_no = ?");
    $stmt->bind_param("sssss", $namaPembeli, $noTlp, $email, $tanggal, $noBooklet);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data berhasil disimpan!'); window.location.href='internal.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menyimpan data!') window.location.href='internal.php';</script>";
    }

    $stmt->close();
    $cek->close();
    $konek->close();
    exit;
}
//akhir tambah data customer internal

// Proses update data customer (internal)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["updateC"])) {
    
        function validate_emails($email) {
        $email = trim($email);
        if (empty($email)) {
            // Jika email kosong, isi dengan default
            return 'admin@waterkingdom.id';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        } else {
            return false; // Format email salah
        }
    }

    $tanggal      = date("Y-m-d H:i:s");
    $noBooklet    = sanitize_text($_POST['noBooklet']);
    $namaPembeli  = sanitize_text($_POST['namaPembeli']);
    $noTlp        = sanitize_text($_POST['noTlp']);
    $emailInput   = $_POST['email'] ?? '';
    $email        = validate_emails($emailInput);

    if ($email === false) {
        echo "<script>alert('Format email tidak valid.'); window.location.href='internal.php';</script>";
        exit;
    }

    // Simpan/update data
    $stmt = $konek->prepare("UPDATE booklet SET namaPembeli = ?, noTlp = ?, email = ?, due_date = ? WHERE booklet_no = ?");
    $stmt->bind_param("sssss", $namaPembeli, $noTlp, $email, $tanggal, $noBooklet);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data berhasil disimpan!'); window.location.href='internal.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menyimpan data!') window.location.href='internal.php';</script>";
    }

    $stmt->close();
    $cek->close();
    $konek->close();
    exit;

}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $result = mysqli_query($konek, "SELECT * FROM employee_card WHERE alamat_email='$username'");

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            // if ($password === $row['pwd'] && $level === $row['granting_level'] ) {
            if ($password === $row['pwd'] ) {
                // Simpan data ke session
                $_SESSION['Employee_ID'] = $row['Employee_ID'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['level'] = $row['granting_level'];
                
                // Tentukan redirect berdasarkan level
                $redirect = 'index.php'; // default fallback jika level tidak dikenali

                if ($row['granting_level'] == '8') {
                    $redirect = 'users/home.php';
                } elseif ($row['granting_level'] == '5') {
                    $redirect = 'fat/home.php';
                } elseif ($row['granting_level'] == '4') {
                    $redirect = 'HRD/home.php';
                } elseif ($row['granting_level'] == '9') {
                    $redirect = 'staff/home.php';
                } 

                error_log("Login berhasil: " . $_SESSION['name'] . " (Level: " . $row['granting_level'] . ")");

                echo json_encode([
                    'status' => 'success',
                    'redirect' => $redirect
                ]);
                exit;
            }
        }

        echo json_encode(['status' => 'error', 'message' => 'Username atau password salah']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    }
    exit;
}

// tampilkan penjualan booklet by vendor data base
$data = $konek->query("SELECT TRIM(vendor_name) AS vendor_name, COUNT(namaPembeli) AS jumlah_nama FROM booklet
                        WHERE vendor_name IS NOT NULL AND TRIM(vendor_name) <> 'WK' AND TRIM(vendor_name) <> '' AND TRIM(vendor_name) <> '-'
                        AND namaPembeli IS NOT NULL AND TRIM(namaPembeli) <>'' AND TRIM(namaPembeli) <>'-' GROUP BY TRIM(vendor_name)");

$vendor = [];
$jumlah = [];

while ($row = $data->fetch_assoc()) {
    $vendor[] = substr($row['vendor_name'],3);
    $jumlah[] = $row['jumlah_nama'];
}
// tampilkan penjualan booklet karyawan WK
$data = $konek->query("SELECT marketing_id, COUNT(namaPembeli) AS nama FROM booklet
                        WHERE vendor_name = 'WK' AND namaPembeli !='' GROUP BY marketing_id");

$karyawan = [];
$jumlah1 = [];

while ($row = $data->fetch_assoc()) {
    $karyawan[] = substr($row['marketing_id'],7);
    $jumlah1[] = $row['nama'];
}

//tampilkan data penjualan booklet oleh karyawan
$data = $konek->query("
    SELECT 
        marketing_id,
        COUNT(*) AS total_data,
        COUNT(CASE WHEN namaPembeli IS NOT NULL AND namaPembeli != '' AND namaPembeli != '-' THEN 1 END) AS terisi,
        COUNT(*) - COUNT(CASE WHEN namaPembeli IS NOT NULL AND namaPembeli != '' AND namaPembeli != '-' THEN 1 END) AS belum_terisi
    FROM booklet
    WHERE vendor_name = 'WK'
    GROUP BY marketing_id
");

$laporan = [];

while ($row = $data->fetch_assoc()) {
    $laporan[] = $row;
}

//tampilkan data penjualan booklet oleh Vendor
$data = $konek->query("
    SELECT 
        vendor_name,
        COUNT(*) AS total_data1,
        COUNT(CASE WHEN namaPembeli IS NOT NULL AND namaPembeli != '' AND namaPembeli != '-' THEN 1 END) AS terjual,
        COUNT(*) - COUNT(CASE WHEN namaPembeli IS NOT NULL AND namaPembeli != '' AND namaPembeli != '-' THEN 1 END) AS belum_terjual
    FROM booklet
    WHERE vendor_name IS NOT NULL AND vendor_name != '' AND vendor_name != '-' AND vendor_name != 'WK'
    GROUP BY vendor_name
");

$lapVen = [];
while ($row = $data->fetch_assoc()) {
    $lapVen[] = $row;
}


?>