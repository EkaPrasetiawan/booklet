<?php

// === KONFIGURASI DATABASE ===
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kingdom_system";
$konek = new mysqli($host, $user, $pass, $db);
if ($konek->connect_error) {
    die(" Koneksi gagal: " . $konek->connect_error);
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

?>