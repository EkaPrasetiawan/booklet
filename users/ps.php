<?php
// === KONFIGURASI DATABASE ===
require '../asset/koneksi.php';

// === TANGANI REQUEST AJAX ===
function formatTgl($datetime)
{
    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    // $date  = new DateTime($datetime);
    // $hari  = $date->format('d');
    // $bulanIndex = (int)$date->format('m');
    // $tahun = $date->format('Y');

    // return $hari . ' ' . $bulan[$bulanIndex] . ' ' . $tahun;

    $today = new DateTime();
    $today->setTime(0,0,0);

    $date = new DateTime($datetime);
    $date->setTime(0,0,0);

    $hari  = $date->format('d');
    $bulanIndex = (int)$date->format('m');
    $tahun = $date->format('Y');

    $formattedDate = $hari . ' ' . $bulan[$bulanIndex] . ' ' . $tahun;

    // Hitung selisih hari
    $diff = $today->diff($date);
    $selisihHari = (int)$diff->format('%r%a'); // bisa negatif
        if ($selisihHari > 0) {
        return $formattedDate . " (" . $selisihHari . " hari lagi)";
    } elseif ($selisihHari < 0) {
        return $formattedDate . " (Expired " . abs($selisihHari) . " hari yang lalu)";
    } else {
        return $formattedDate . " (Hari ini)";
    }
}

// === TANGANI REQUEST AJAX ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['noBooklet']) && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $noBooklet = preg_replace("/[^0-9]/", "", $_POST['noBooklet']);

    if (strlen($noBooklet) !== 6) {
        echo "<div class='alert alert-danger'>Nomor booklet tidak valid.</div>";
        exit;
    }

    $stmt = $konek->prepare("SELECT namaPembeli, noTlp, email, sales_name, vendor_name, booklet_no,
                            berlaku FROM booklet WHERE booklet_no = ?");
    $stmt->bind_param("s", $noBooklet);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();

        if (empty(trim($data['namaPembeli'])) ||
            empty(trim($data['noTlp'])) ||
            empty(trim($data['email']))) {
            // echo "<div class='alert alert-warning'>❌ Nomor booklet belum diverifikasi.</div>";
            echo "<div class='alert alert-warning'>
            <p>Nomor Booklet Belum Diverifikasi.</p>
            <p>Silahkan Hubungi Sales Penjual Booklet</p>
            <p>Sales: " . substr(htmlspecialchars($data['vendor_name']), 3) . "</p>
            </div>";
            exit;
        }
        $today = new DateTime();
        $today->setTime(0, 0, 0);

        $berlaku = new DateTime($data['berlaku']);
        $berlaku->setTime(0, 0, 0);

        $todayFormatted   = $today->format('Y-m-d');
        $berlakuFormatted = $berlaku->format('Y-m-d');

        // Format menjadi: 02 Februari 2026
        $tglTampil = formatTgl($data['berlaku']);

        if ($berlaku < $today) {
            echo "
                <div class='alert alert-danger'>
                    <strong>⚠ Booklet Expired</strong><br>
                    Masa berlaku telah habis pada 
                    " . htmlspecialchars($tglTampil) . "
                </div>
            ";
            exit;
        }

        // ================================
        // JIKA MASIH AKTIF
        // ================================
        echo "
            <div class='card shadow-sm'>
                <div class='card-header bg-success text-white'>
                    Booklet Aktif
                </div>
                <div class='card-body'>
                    <p><strong>Nomor Booklet:</strong> " . htmlspecialchars($data['booklet_no']) . "</p>
                    <p><strong>Nama Pembeli:</strong> " . htmlspecialchars($data['namaPembeli']) . "</p>
                    <p><strong>No Telepon:</strong> " . htmlspecialchars($data['noTlp']) . "</p>
                    <p><strong>Email:</strong> " . htmlspecialchars($data['email']) . "</p>
                    <p><strong>Nama Sales:</strong> " . htmlspecialchars($data['sales_name']) . "</p>
                    <p><strong>Vendor:</strong> " . htmlspecialchars($data['vendor_name']) . "</p>
                    <p><strong>Berlaku Sampai:</strong> " . htmlspecialchars($tglTampil) . "</p>
                    <p><strong>Status:</strong>Terverifikasi</p>
                </div>
            </div>
        ";
    } else {
        echo "<div class='alert alert-danger'>Nomor booklet belum diverifikasi.</div>";
    }

    $stmt->close();
    $konek->close();
    exit;
}

?>