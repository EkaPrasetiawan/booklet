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

header('Content-Type: application/json');
require '../asset/koneksi.php';

// Fungsi sanitasi dasar
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

$action = $_REQUEST['action'] ?? '';

if ($action == 'fetch') {
    // Tidak digunakan di sini karena fetch data ada di agency.php
    echo json_encode(['success' => false, 'message' => 'Akses tidak valid']);
    exit;
}

if ($action == 'get') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        exit;
    }
    $stmt = $konek->prepare("SELECT * FROM agency WHERE idagency=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $agency = $res->fetch_assoc();
    $stmt->close();

    if (!$agency) {
        echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
        exit;
    }

    echo json_encode(['success' => true, 'agency' => $agency]);
    exit;
}

if ($action == 'tambah' || $action == 'update') {
    // Ambil dan sanitasi input
    $kdAgency = sanitize($_POST['kdAgency'] ?? '');
    $namaAgency = sanitize($_POST['namaAgency'] ?? '');
    $namaPic = sanitize($_POST['namaPic'] ?? '');
    $noTlp = preg_replace("/[^0-9+\-\s]/", "", $_POST['noTlp'] ?? '');
    $email = $_POST['email'] ?? '';
    $alamat = sanitize($_POST['alamat'] ?? '');

    // Validasi sederhana
    if (!$kdAgency || !$namaAgency || !$namaPic || !$noTlp || !$email || !$alamat) {
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
        exit;
    }

    if (!validate_email($email)) {
        echo json_encode(['success' => false, 'message' => 'Format email tidak valid']);
        exit;
    }

    if ($action == 'tambah') {
        $stmt = $konek->prepare("INSERT INTO agency (agency_number, name, pic, noTlp, email, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $kdAgency, $namaAgency, $namaPic, $noTlp, $email, $alamat);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil ditambahkan']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan data']);
        }
        $stmt->close();
        exit;
    }

    if ($action == 'update') {
        $id = intval($_POST['idagency'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }
        $stmt = $konek->prepare("UPDATE agency SET agency_number=?, name=?, pic=?, noTlp=?, email=?, address=? WHERE idagency=?");
        $stmt->bind_param("ssssssi", $kdAgency, $namaAgency, $namaPic, $noTlp, $email, $alamat, $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diupdate']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate data']);
        }
        $stmt->close();
        exit;
    }
}

if ($action == 'delete') {
    $id = intval($_POST['id'] ?? 0);
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        exit;
    }
    $stmt = $konek->prepare("DELETE FROM agency WHERE idagency=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus data']);
    }
    $stmt->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenali']);