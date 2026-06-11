<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'koneksi.php';
date_default_timezone_set("Asia/Jakarta");

$data1 = $konek->query("
    SELECT 
        b.marketing_id,
        COUNT(*) AS total_pengambilan,
        COUNT(CASE WHEN b.namaPembeli != '' AND b.namaPembeli IS NOT NULL THEN 1 END) AS terjual,
        COUNT(CASE WHEN (b.namaPembeli = '' OR b.namaPembeli IS NULL) THEN 1 END) AS belum_terjual,
        COUNT(CASE WHEN b.kredit = 1 THEN 1 END) AS dibayar,
        COUNT(CASE WHEN b.namaPembeli != '' AND b.kredit = 0 THEN 1 END) AS belum_dibayar,
        e.telp_hp
    FROM booklet b
    LEFT JOIN employee_card e
        ON TRIM(SUBSTRING(b.marketing_id, LOCATE(' ', b.marketing_id) + 1)) = TRIM(e.name)
    WHERE b.vendor_name = 'WK'
    GROUP BY b.marketing_id
");

if (!$data1) {
    die("Query Error: " . $konek->error);
}

$konfirmasi = [];
while ($row = $data1->fetch_assoc()) {
    $konfirmasi[] = $row;
}

$data = $konek->query("
    SELECT 
        marketing_id,
        COUNT(*) AS total_pengambilan,
        COUNT(CASE WHEN namaPembeli != '' AND namaPembeli IS NOT NULL THEN 1 END) AS terjual,
        COUNT(CASE WHEN (namaPembeli = '' OR namaPembeli IS NULL) THEN 1 END) AS belum_terjual,
        COUNT(CASE WHEN kredit = 1 THEN 1 END) AS dibayar,
        COUNT(CASE WHEN namaPembeli != '' AND kredit = 0 THEN 1 END) AS belum_dibayar
    FROM booklet
    WHERE vendor_name = 'WK'
    GROUP BY marketing_id
");


if (!$data) {
    die("Query Error: " . $konek->error);
}

$pembayaran = [];

while ($row = $data->fetch_assoc()) {
    $pembayaran[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'get_pembayaran_terbaru') {
    $data = $konek->query("
        SELECT 
            marketing_id,
            COUNT(*) AS total_pengambilan,
            COUNT(CASE WHEN namaPembeli != '' AND namaPembeli IS NOT NULL THEN 1 END) AS terjual,
            COUNT(CASE WHEN (namaPembeli = '' OR namaPembeli IS NULL) THEN 1 END) AS belum_terjual,
            COUNT(CASE WHEN kredit = 1 THEN 1 END) AS dibayar,
            COUNT(CASE WHEN namaPembeli != '' AND kredit = 0 THEN 1 END) AS belum_dibayar
        FROM booklet
        WHERE vendor_name = 'WK'
        GROUP BY marketing_id
    ");

    $pembayaran = [];
    while ($row = $data->fetch_assoc()) {
        $pembayaran[] = $row;
    }

    echo json_encode($pembayaran);
    exit;
}

function getClosing($konek, $tanggal){
    $closing = [];
    $stmt = $konek->prepare("SELECT vb.id AS id, vb.vocher_head AS vocher_name, vb.penerima as jenis, v.batch_id AS batch_id, SUM(v.status = 1) AS terpakai, v.used_at AS tanggal
    FROM vocher_batch vb JOIN vocher v ON v.batch_id = vb.id WHERE DATE(v.used_at) = ? GROUP BY vb.vocher_head DESC");
    $stmt->bind_param("s", $tanggal);
    $stmt->execute();
    $result = $stmt->get_result();
    $closing = [];
    while ($row = $result->fetch_assoc()) {
        $closing[] = $row;
    }
    return $closing;
}

function viewJenisVocher($konek){
    $jenisVocher = [];
    $result = $konek->query("SELECT * FROM vocher_type");
    while ($row = $result->fetch_assoc()) {
        $jenisVocher[] = $row;
    }
    return $jenisVocher;
}

function viewTiketOnline($konek){
    $jenisTiket = [];
    $result = $konek->query("SELECT * FROM type_tiket");
    while ($row = $result->fetch_assoc()) {
        $jenisTiket[] = $row;
    }
    return $jenisTiket;
}

function viewBooklet($konek){
    $booklet = [];
    $result = $konek->query("SELECT idbooklet, booklet_no, marketing_id, namaPembeli, berlaku, vendor_name, tgl_pengambilan FROM booklet WHERE marketing_id IS NOT NULL AND marketing_id != ''");
    while ($row = $result->fetch_assoc()) {
        $booklet[] = $row;
    }
    return $booklet;
}

function getEmptyBookletNO($konek){
    $emptyBooklet =[];
    $result = $konek->query("SELECT booklet_no FROM booklet
                            WHERE (marketing_id IS NULL OR marketing_id = '' OR marketing_id ='-')
                            AND (namaPembeli IS NULL OR namaPembeli = '' OR namaPembeli = '-')
                            AND (journal_number IS NULL OR journal_number = '' OR journal_number = '-')");
    while ($row = $result->fetch_assoc()){
        $emptyBooklet[] = $row;
    }
    return $emptyBooklet;
}

function viewVocher($konek){
    $vocher = [];
    $result = $konek->query("SELECT vb.id AS id, vb.vocher_head AS vocher_head, vb.penerima AS penerima, vb.pemohon AS pemohon, vb.expired AS exp,
    MIN(v.no_vocher) AS no_awal,
    MAX(v.no_vocher) AS no_akhir,
    COUNT(v.id_vocher) AS total_vocher,
    SUM(v.status = 1) AS terpakai,
    SUM(v.status = 0) AS belum_terpakai
    FROM vocher_batch vb
    JOIN vocher v ON v.batch_id = vb.id
    WHERE vb.status <> 'rusak'
    GROUP BY vb.id
    ORDER BY vb.created DESC");
    while ($row = $result->fetch_assoc()) {
        $vocher[] = $row;
    }
    return $vocher;
}

function viewVocherBroken($konek){
    $vcBroken = [];
    $result = $konek->query("SELECT vb.id AS id, vb.vocher_head AS vocher_head, vb.penerima AS penerima, vb.pemohon AS pemohon, vb.memo AS memo,
    MIN(v.no_vocher) AS no_awal,
    MAX(v.no_vocher) AS no_akhir,
    COUNT(v.id_vocher) AS total_vocher
    FROM vocher_batch vb
    JOIN vocher v ON v.batch_id = vb.id
    WHERE vb.status = 'rusak'
    GROUP BY vb.id
    ORDER BY vb.created DESC");
    while ($row = $result->fetch_assoc()) {
        $vcBroken[] = $row;
    }
    return $vcBroken;
}

function viewPengambilan($konek){
    $tampilKd = [];
    $result = $konek->query("SELECT marketing_id, journal_number, berlaku, tgl_pengambilan, vendor_name, COUNT(marketing_id) AS total
    FROM booklet WHERE marketing_id IS NOT NULL AND marketing_id <> '' AND journal_number IS NOT NULL AND journal_number <> ''
    GROUP BY journal_number DESC");
    while ($row = $result->fetch_assoc()){
        if ($row['vendor_name'] === "WK" && strlen($row['marketing_id']) > 7) {
            $row['marketing_id'] = substr($row['marketing_id'], 7);
        }
        $tampilKd[] = $row;
    }
    return $tampilKd;
}

function getKodeBooklet($konek){
    $tahun = date('y');
    $bulan = date('m');
    $prefix = "BKT/$tahun/$bulan/";

    $sql = "SELECT MAX(CAST(SUBSTRING_INDEX(journal_number, '/', -1) AS UNSIGNED)) AS max_data
        FROM booklet
        ORDER BY journal_number DESC LIMIT 1";
    $stmt = $konek->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $next = ($row && $row['max_data']) ? $row['max_data'] + 1 : 1;
    $nextformat = str_pad($next, 5, '0', STR_PAD_LEFT);

    $newKode = $prefix . $nextformat;
    return $newKode;
}

function getEmploye($konek){
    $karyawan = [];
    $data = $konek->query("SELECT Employee_ID, name FROM employee_card");
    if($data){
        while ($row = $data->fetch_assoc()){
            $karyawan[] = $row;
        }
    } else {
        error_log("error data: ".$konek->error);
    }
    return $karyawan;
}

function getAgency($konek){
    $agency = [];
    $result =$konek->query("SELECT idagency, name, pic FROM agency");
    if($result){
        while($row = $result->fetch_assoc()){
            $agency [] = $row;
        }
    } else {
        error_log("error data: ".$konek->error);
    }
    return $agency;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marketing_id'])) {
    $id = $konek->real_escape_string($_POST['marketing_id']);

    $result = $konek->query("
        SELECT booklet_no, namaPembeli
        FROM booklet
        WHERE marketing_id = '$id'
        AND namaPembeli IS NOT NULL AND namaPembeli != ''
        AND kredit = 0
    ");

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    // echo json_encode($data);
        // Debug jika data kosong
    if (empty($data)) {
        echo json_encode([]);
    } else {
        echo json_encode($data);
    }
    exit;
}

// ========== VALIDASI PEMBAYARAN ================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'validasi_kredit') {
    if (isset($_POST['booklet_no'])) {
        $jumlah = 0;
        foreach ($_POST['booklet_no'] as $bookletNo) {
            $no = $konek->real_escape_string($bookletNo);
            $query = "UPDATE booklet SET kredit = 1 WHERE booklet_no = '$no'";
            if ($konek->query($query)) {
                $jumlah++;
            }
        }
        echo "sukses";
    } else {
        echo "kosong";
    }
    exit; // Penting agar tidak lanjut proses lain
}

// Ambil detail berdasarkan booklet_no
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'ambil_detail_booklet') {
    $booklet_no = $konek->real_escape_string($_POST['booklet_no']);
    $q = $konek->query("SELECT booklet_no, marketing_id, journal_number, tgl_pengambilan FROM booklet WHERE booklet_no = '$booklet_no' AND namaPembeli = '' AND vendor_name='wk'");

    if ($q->num_rows > 0) {
        echo json_encode($q->fetch_assoc());
    } else {
        echo json_encode(['status' => 'not_found']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'kosongkan_data') {
    $booklet_no = $konek->real_escape_string($_POST['booklet_no']);
    $user = $_SESSION['name'];
    $result = $konek->query("SELECT booklet_no, marketing_id, journal_number, tgl_pengambilan FROM booklet WHERE booklet_no = '$booklet_no'"); //ambil data yang akan di pindahkan ke log

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Insert data ke dalam tabel booklet_log
        $query_log = "INSERT INTO booklet_log (booklet_no, marketing_id, journal_number, tgl_pengambilan, users) 
                        VALUES ('{$row['booklet_no']}', '{$row['marketing_id']}', '{$row['journal_number']}', '{$row['tgl_pengambilan']}', '$user')";
        
        $log_result = $konek->query($query_log);

        if ($log_result) {
            // Jika berhasil disalin ke tabel booklet_log, lakukan penghapusan
            $q = $konek->query("
                UPDATE booklet 
                SET 
                    marketing_id = NULL,
                    journal_number = NULL,
                    tgl_pengambilan = '0000-00-00 00:00:00',
                    vendor_name = ''
                WHERE booklet_no = '$booklet_no'
            ");

            if ($q) {
                echo "sukses";
            } else {
                echo "gagal";
            }
        } else {
            echo "gagal saat menyimpan log data";
        }
    } else {
        echo "Data booklet tidak ditemukan";
    }
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])){

    if($_POST['aksi'] === 'tambah_noBooklet'){
        try{
            $konek->begin_transaction();
            $noStart = isset($_POST['noStart']) ? $_POST['noStart'] : '';
            $noEnd   = isset($_POST['noEnd']) ? $_POST['noEnd'] : '';
            $expired = isset($_POST['expired']) ? $_POST['expired'] : '';
            
            if (strtotime($expired) < strtotime(date('Y-m-d'))) {
                throw new Exception('Tanggal expired tidak boleh di masa lalu');
            }

            $expiredDate = date('Y-m-d 23:59:59', strtotime($expired));
    
            if(strlen($noStart) != 6 || strlen($noEnd) != 6){
                echo json_encode(['status' => 'error', 'message' => 'Nomor Booklet harus 6 digit']);
                exit;
            }
            if((int)$noStart > (int)$noEnd){
                echo json_encode(['status' => 'error', 'message' => 'Nomor awal tidak boleh lebih besar dari nomor akhir']);
                exit;
            }
            //cek data
            $stmt = $konek->prepare(" SELECT COUNT(*) as total FROM booklet WHERE booklet_no BETWEEN ? AND ?");
            $stmt->bind_param("ss", $noStart, $noEnd); // VARCHAR â†’ pakai "ss"
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            if ($result['total'] > 0) {
                // Ambil contoh data yang bentrok
                $detail = $konek->prepare("SELECT booklet_no FROM booklet WHERE booklet_no BETWEEN ? AND ?
                    LIMIT 5
                ");
                $detail->bind_param("ss", $noStart, $noEnd);
                $detail->execute();
                $resDetail = $detail->get_result();
    
                $list = [];
                while ($row = $resDetail->fetch_assoc()) {
                    $list[] = $row['booklet_no'];
                }
    
                // rollback karena tidak lanjut insert
                $konek->rollback();
                echo json_encode([
                    'status' => 'exist',
                    'message' => 'Nomor booklet sudah ada di database',
                    'data' => $list
                ]);
                exit;
            }
            // BULK INSERT (BATCHING)
            $batchSize = 500;
            $currentBatch = [];

            for ($i = (int)$noStart; $i <= (int)$noEnd; $i++) {
                // format tetap 6 digit
                $formatted = str_pad($i, 6, "0", STR_PAD_LEFT);
                $currentBatch[] = "('" . $konek->real_escape_string($formatted) . "', '" . $expiredDate . "')";
                if (count($currentBatch) >= $batchSize) {
                    $values = implode(",", $currentBatch);
                    $query = "INSERT INTO booklet (booklet_no, berlaku) VALUES $values";
                    $konek->query($query);
                    $currentBatch = []; // reset batch
                }
            }
            // insert sisa
            if (!empty($currentBatch)) {
                $values = implode(",", $currentBatch);
                $query = "INSERT INTO booklet (booklet_no, berlaku) VALUES $values";
                $konek->query($query);
            }
            // COMMIT
            $konek->commit();
            echo json_encode([
                'status' => 'success']);
        } catch (Exception $e){
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        if (isset($stmt)) {
            $stmt->close();
        }
        $konek->close();
    }
}


if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])){

    if($_POST['aksi'] === 'tambah_jenisVocher'){
        $jenis = trim($_POST['judul']?? '');

        $jenis   = mb_strtoupper($jenis, 'UTF-8');
        
        $stmt = $konek->prepare("INSERT INTO vocher_type (jenis) VALUES(?)");
        $stmt->bind_param("s", $jenis);
        if($stmt->execute()){
            $newData = [
                "jenis" => $jenis
            ];

            logActivity(
                $konek,
                $_SESSION['Employee_ID'],     // id user yang sedang login
                "add",                    // jenis aksi
                "vocher_type",           // nama tabel
                $jenis,                   // ID data
                '',                     // old_value (karena INSERT)
                json_encode($newData)     // new_value
            );
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
        $stmt->close();
        exit;
    }

    if($_POST['aksi'] === 'update_jenisVocher'){
        $idJenis = trim($_POST['idJenis']);
        $judul = trim($_POST['upJudul']);

        $stmt_cek = $konek->prepare("SELECT jenis FROM vocher_type WHERE id = ?");
        $stmt_cek->bind_param("i", $idJenis);
        $stmt_cek->execute();
        $result_cek = $stmt_cek->get_result();
        $oldData = $result_cek->fetch_assoc();
        $stmt_cek->close();

        if(!$oldData){
            echo json_encode(['status' => 'error']);
            exit;
        }

        if($oldData['jenis'] === $judul){
            echo json_encode(['status' => 'nochange']);
            exit;
        }
        $judul = mb_strtoupper($judul, 'UTF-8');

        // Update data
        $stmt_update = $konek->prepare("UPDATE vocher_type SET jenis = ? WHERE id = ?");
        $stmt_update->bind_param("si", $judul, $idJenis);
        if($stmt_update->execute()){
            logActivity(
                $konek,
                $_SESSION['Employee_ID'],     // id user yang sedang login
                "update",                    // jenis aksi
                "vocher_type",               // nama tabel
                $idJenis,                    // ID data
                json_encode($oldData),       // old_value
                json_encode(['jenis'=>$judul])  // new_value
            );
            echo json_encode(['status' => 'success']);
            exit;
        } else {
            echo json_encode(['status' => 'error']);
        }
        $stmt_update->close();
        exit;
    }

    if($_POST['aksi'] === 'tambah_vocher'){
        $type = trim($_POST['type']?? '');
        $numberSt = trim($_POST['numberSt']?? '');
        $numberNd = trim($_POST['numberNd']?? '');
        $penerima = trim($_POST['penerima']?? '');
        $pemohon = trim($_POST['pemohon']?? '');
        $exp = $_POST['expired']?? '';
        $user = $_SESSION['name'];
        $tglInput = date("Y-m-d H:i:s");

        $penerima = mb_strtoupper($penerima, 'UTF-8');
        $pemohon = mb_strtoupper($pemohon, 'UTF-8');
        $total = ((int)$numberNd - (int)$numberSt) + 1;

        if ((int)$numberSt > (int)$numberNd) {
            die("Nomor awal tidak boleh lebih besar dari nomor akhir");
        }

        // CEK APAKAH NOMOR SUDAH ADA
        $cekStmt = $konek->prepare("SELECT no_vocher FROM vocher WHERE no_vocher BETWEEN ? AND ? LIMIT 1");
        $cekSt = str_pad((int)$numberSt, 6, "0", STR_PAD_LEFT);
        $cekNd = str_pad((int)$numberNd, 6, "0", STR_PAD_LEFT);

        $cekStmt->bind_param("ss", $cekSt, $cekNd);
        $cekStmt->execute();
        $cekStmt->store_result();

        if ($cekStmt->num_rows > 0) {
            echo json_encode([
                'status' => 'nomorin'
            ]);
            exit;
        }

        $cekStmt->close();

        try {
            // Mulai transaksi
            $konek->begin_transaction();

            /// 1. INSERT BATCH
            $stmtBatch = $konek->prepare("INSERT INTO vocher_batch 
                (vocher_head, penerima, pemohon, expired, created, created_by) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmtBatch->bind_param(
                "ssssss",
                $type,
                $penerima,
                $pemohon,
                $exp,
                $tglInput,
                $user
            );

            $stmtBatch->execute();

            $batch_id = $stmtBatch->insert_id;

            $stmtVoucher = $konek->prepare("INSERT INTO vocher (no_vocher, batch_id)
                VALUES (?, ?)
            ");

            for ($i = (int)$numberSt; $i <= (int)$numberNd; $i++) {
                $noVocher = str_pad($i, 6, "0", STR_PAD_LEFT);
                $stmtVoucher->bind_param("si", $noVocher, $batch_id);
                $stmtVoucher->execute();
            }
            $newData = [
            "type"        => $type,
            "range_awal"  => $numberSt,
            "range_akhir" => $numberNd,
            "jumlah"      => $total,
            "penerima"    => $penerima,
            "pemohon"     => $pemohon,
            "expired"     => $exp,
            "Pembuat"     => $user
            ];
            logActivity(
                $konek,
                $_SESSION['Employee_ID'],     // id user yang sedang login
                "add",                    // jenis aksi
                "vocher",                 // nama tabel
                $batch_id,         // ID data
                '',                     // old_value (karena INSERT)
                json_encode($newData)     // new_value
            );

            // $stmtBatch->close();
            // $stmtVoucher->close();
            $konek->commit();
            echo json_encode(['status' => 'success']);
        } catch (Exception $e) {
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()]);
        }
        exit;
    }

    if($_POST['aksi'] === 'update_vocher'){
        $id = trim($_POST['idVocher']);
        $type = trim($_POST['up_type']);
        $penerima = trim($_POST['up_penerima']);
        $pemohon = trim($_POST['up_pemohon']);
        $exp = trim($_POST['up_expired']);

        if(empty($id)){
            echo json_encode(['status'=>'error']);
            exit;
        }

        $stmtCek = $konek->prepare("SELECT vocher_head, penerima, pemohon, expired FROM vocher_batch WHERE id = ?");
        $stmtCek->bind_param("i", $id);
        $stmtCek->execute();
        $resultCek = $stmtCek->get_result();
        $oldData = $resultCek->fetch_assoc();
        $stmtCek->close();

        if(!$oldData){
            echo json_encode(['status' => 'error']);
            exit;
        }

        $penerima = mb_strtoupper($penerima, 'UTF-8');
        $pemohon = mb_strtoupper($pemohon, 'UTF-8');

        if(
            $oldData['vocher_head'] === $type &&
            $oldData['penerima'] === $penerima &&
            $oldData['pemohon'] === $pemohon &&
            $oldData['expired'] === $exp)
        {
            echo json_encode(['status' => 'nochange']);
            exit;
        }

        try {
            $konek->begin_transaction();

            $stmt_update = $konek->prepare("UPDATE vocher_batch SET vocher_head = ?, penerima = ?, pemohon = ?, expired = ? WHERE id = ?");
            $stmt_update->bind_param("ssssi", $type, $penerima, $pemohon, $exp, $id);
            if($stmt_update->execute()){
                $newData = [
                    "type"        => $type,
                    "penerima"    => $penerima,
                    "pemohon"     => $pemohon,
                    "expired"     => $exp
                ];
                logActivity(
                    $konek,
                    $_SESSION['Employee_ID'],     // id user yang sedang login
                    "update",                    // jenis aksi
                    "vocher_batch",                 // nama tabel
                    $id,         // ID data
                    json_encode($oldData),       // old_value
                    json_encode($newData)  // new_value
                );
                $konek->commit();
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
            $stmt_update->close();
        } catch (Exception $e) {
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    if($_POST['aksi'] === 'cek_vocher'){
        $numberSt = $_POST['numberSt'] ?? '';
        $numberNd = $_POST['numberNd'] ?? '';

        if(strlen($numberSt) != 6 || strlen($numberNd) != 6){
            echo json_encode([
                "status" => "error",
                "message" => "Nomor Vocher harus 6 digit"
            ]);
            exit;
        }

        // Cek apakah ada lebih dari satu batch_id dalam range
        $cekBatch = $konek->prepare("
            SELECT COUNT(DISTINCT batch_id) as total_batch
            FROM vocher
            WHERE no_vocher BETWEEN ? AND ?
        ");

        $cekBatch->bind_param("ss", $numberSt, $numberNd);
        $cekBatch->execute();
        $resultBatch = $cekBatch->get_result();
        $batchData = $resultBatch->fetch_assoc();

        if($batchData['total_batch'] > 1){
            echo json_encode([
                "status" => "error",
                "message" => "Nomor Voucher Berbeda Batch, Silhkan input Pervoucher"]);
            exit;
        }

        $stmt = $konek->prepare("
            SELECT v.no_vocher, v.status, used_at,
                b.vocher_head, b.penerima, b.expired
            FROM vocher v
            JOIN vocher_batch b ON v.batch_id = b.id
            WHERE v.no_vocher BETWEEN ? AND ?
            LIMIT 1
        ");

        $stmt->bind_param("ss", $numberSt, $numberNd);
        $stmt->execute();
        $result = $stmt->get_result();

        if($row = $result->fetch_assoc()){

            $today = date('Y-m-d');
            $expiredDate = date('Y-m-d', strtotime($row['expired']));
            $isExpired = ($expiredDate < $today);
            $isUsed = ($row['status'] == 1);

            // Format tanggal Indonesia
            function tanggalIndo($tanggal){
                $bulan = [
                    1 => 'Januari','Februari','Maret','April','Mei','Juni',
                    'Juli','Agustus','September','Oktober','November','Desember'
                ];

                $pecah = explode('-', date('Y-m-d', strtotime($tanggal)));
                return ltrim($pecah[2], '0') . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
            }

            $expiredFormatted = tanggalIndo($row['expired']);

            //format used_at jika sudah digunakan
            $usedAtFormatted = null;
            if($isUsed && !empty($row['used_at'])){
                $usedAtFormatted = tanggalIndo($row['used_at']);
            }

            echo json_encode([
                "status" => "success",
                "data" => [
                    "vocher_head" => $row['vocher_head'],
                    "penerima" => $row['penerima'],
                    "expired" => $expiredFormatted,
                    "status" => $row['status'],
                    "isExpired" => $isExpired,
                    "isUsed" => $isUsed,
                    "used_at" => $usedAtFormatted
                ]
            ]);

        } else {
            echo json_encode([
                "status" => "not_found"
            ]);
        }
        exit;
    }

    if($_POST['aksi'] === 'verifikasi_vocher'){

        $numberSt = $_POST['numberSt'] ?? '';
        $numberNd = $_POST['numberNd'] ?? '';
        $today = date('Y-m-d H:i:s');

        $konek->begin_transaction();
        try {
            //Cek apakah ada yang sudah digunakan atau expired
            $stmt = $konek->prepare(" SELECT COUNT(*) as total_invalid
                FROM vocher v
                JOIN vocher_batch b ON v.batch_id = b.id
                WHERE v.no_vocher BETWEEN ? AND ?
                AND (v.status = 1 OR b.expired < CURDATE())");

            $stmt->bind_param("ss", $numberSt, $numberNd);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if($row['total_invalid'] > 0){
                throw new Exception("Sebagian vocher sudah digunakan atau expired");
            }

            //Update hanya yang masih status = 0
            $stmt_update = $konek->prepare(" UPDATE vocher SET status = 1, used_at = ?
                WHERE no_vocher BETWEEN ? AND ?
                AND status = 0");
            $stmt_update->bind_param("sss", $today, $numberSt, $numberNd);
            $stmt_update->execute();

            if($stmt_update->affected_rows <= 0){
                throw new Exception("Gagal melakukan verifikasi");
            }
            //Logging
            $newData = [
                "status" => "terpakai",
                "used_at" => $today
            ];
            logActivity(
                $konek,
                $_SESSION['Employee_ID'],
                "verifikasi",
                "vocher",
                "$numberSt - $numberNd",
                '',
                json_encode($newData)
            );

            $konek->commit();
            echo json_encode([
                "status" => "success"]);
            $stmt_update->close();
            exit();
        } catch (Exception $e){
            $konek->rollback();
            echo json_encode([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
        exit;
    }

    if($_POST['aksi'] === 'cek_closing'){

        $tanggal = $_POST['tanggal'];
        $closing = getClosing($konek, $tanggal);

        echo json_encode([
            "status" => "success",
            "data" => $closing
        ]);
    }

    //hitung voucher
    if ($_POST['aksi'] === 'hitung_voucher2') {

        $numberSt  = trim($_POST['numberSt']);
        $numberNd = trim($_POST['numberNd']);

        //ALIDASI WAJIB (jangan percaya frontend)
        if (!is_numeric($numberSt) || !is_numeric($numberNd)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor harus berupa angka'
            ]);
            exit;
        }

        $numberSt  = (int)$numberSt;
        $numberNd = (int)$numberNd;
        //VALIDASI RANGE (SAMA DENGAN FRONTEND)
        if ($numberSt > $numberNd) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor awal tidak boleh lebih besar dari nomor akhir'
            ]);
            exit;
        }

        //BATASI RANGE (optional tapi recommended)
        if (($numberNd - $numberSt) > 1000) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Range terlalu besar (maksimal 1000)'
            ]);
            exit;
        }

        // total
        $total2 = $numberNd - $numberSt + 1;
        echo json_encode([
            'status' => 'success',
            'total' => $total2
        ]);
        exit;
    }

    //hitung voucher rusak
    if ($_POST['aksi'] === 'hitung_voucher') {

        $nbrStr  = trim($_POST['nbrStr']);
        $nbrEnd = trim($_POST['nbrEnd']);

        //ALIDASI WAJIB (jangan percaya frontend)
        if (!is_numeric($nbrStr) || !is_numeric($nbrEnd)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor harus berupa angka'
            ]);
            exit;
        }

        $nbrStr  = (int)$nbrStr;
        $nbrEnd = (int)$nbrEnd;
        //VALIDASI RANGE (SAMA DENGAN FRONTEND)
        if ($nbrStr > $nbrEnd) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor awal tidak boleh lebih besar dari nomor akhir'
            ]);
            exit;
        }

        //BATASI RANGE (optional tapi recommended)
        if (($nbrEnd - $nbrStr) > 1000) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Range terlalu besar (maksimal 1000)'
            ]);
            exit;
        }

        // total
        $total = $nbrEnd - $nbrStr + 1;
        echo json_encode([
            'status' => 'success',
            'total' => $total
        ]);
        exit;
    }

    if($_POST['aksi'] === 'voucher_damage'){
        $type = trim($_POST['type']?? '');
        $nbrStr = trim($_POST['nbrStr']?? '');
        $nbrEnd = trim($_POST['nbrEnd']?? '');
        $penerima = trim($_POST['penerima']?? '');
        $pemohon = trim($_POST['pemohon']?? '');
        $user = $_SESSION['name'];
        $date = date("Y-m-d H:i:s");
        $status = "rusak";
        $memo = trim($_POST['memo']?? '');

        $penerima = mb_strtoupper($penerima, 'UTF-8');
        $pemohon = mb_strtoupper($pemohon, 'UTF-8');
        $total = ((int)$nbrStr - (int)$nbrEnd) + 1;

        //cek nomor voucher
        $stmt_cek = $konek->prepare("SELECT no_vocher FROM vocher WHERE no_vocher BETWEEN ? AND ? LIMIT 1");
        $cekStr = str_pad((int)$nbrStr, 6, "0", STR_PAD_LEFT);
        $cekEnd = str_pad((int)$nbrEnd, 6, "0", STR_PAD_LEFT);

        $stmt_cek->bind_param("ss", $cekStr, $cekEnd);
        $stmt_cek->execute();
        $stmt_cek->store_result();

        if ($stmt_cek->num_rows > 0 ){
            echo json_encode([
                'status' => 'nomorin'
            ]);
            exit;
        }
        $stmt_cek->close();

        try{
            $konek->begin_transaction();

            $stmtBatch = $konek->prepare("INSERT INTO vocher_batch
                                        (vocher_head, penerima, pemohon, created, created_by, status, memo)
                                        VALUES (?,?,?,?,?,?,?)
            ");
            $stmtBatch->bind_param("sssssss", $type, $penerima, $pemohon, $date, $user, $status, $memo);
            $stmtBatch->execute();
            $batch_id = $stmtBatch->insert_id;

            $stmtVoucher = $konek->prepare("INSERT INTO vocher(no_vocher, batch_id, kondisi)
                                        VALUES(?,?,?)");
            for($i = (int)$nbrStr; $i <= (int)$nbrEnd; $i++){
                $noVocher = str_pad($i, 6, "0", STR_PAD_LEFT);
                $stmtVoucher->bind_param("sis", $noVocher, $batch_id, $status);
                $stmtVoucher->execute();
            }
            $newData =[
                "type"          => $type,
                "range_awal"    => $nbrStr,
                "range_akhir"   => $nbrEnd,
                "jumlah"        => $total,
                "penerima"      => $penerima,
                "pemohon"       => $pemohon,
                "Pembuat"       => $user,
                "status"        => $status,
                "memo"          => $memo
            ];
            logActivity(
                $konek,
                $_SESSION['Employee_ID'],
                "add Voucher Rusak",
                "vocher",
                $batch_id,
                '',
                json_encode($newData)
            );
            $konek->commit();
            echo json_encode(['status' => 'success']);
        } catch (Exception $e){
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }
    if($_POST['aksi'] === 'update_vocherBroken'){
        $id = trim($_POST['idVocher']);
        $type = trim($_POST['up_type']);
        $penerima = trim($_POST['up_penerima']);
        $pemohon = trim($_POST['up_pemohon']);
        $memo = trim($_POST['up_memo']);

        if(empty($id)){
            echo json_encode(['status' => 'error']);
            exit;
        }

        $stmtCek = $konek->prepare("SELECT vocher_head, penerima, pemohon, memo FROM vocher_batch WHERE id = ?");
        $stmtCek->bind_param("i", $id);
        $stmtCek->execute();
        $resultCek = $stmtCek->get_result();
        $oldData = $resultCek->fetch_assoc();
        $stmtCek->close();

        if(!$oldData){
            echo json_encode(['status' => 'error']);
            exit;
        }

        $penerima = mb_strtoupper($penerima, 'UTF-8');
        $pemohon = mb_strtoupper($pemohon, 'UTF-8');

        if(
            $oldData['vocher_head'] === $type &&
            $oldData['penerima'] === $penerima &&
            $oldData['pemohon'] === $pemohon &&
            $oldData['memo'] === $memo)
        {
            echo json_encode(['status' => 'nochange']);
            exit;
        }

        try{
            $konek->begin_transaction();
            $stmt_update = $konek->prepare("UPDATE vocher_batch SET vocher_head = ?, penerima = ?, pemohon = ?, memo = ? WHERE id = ?");
            $stmt_update->bind_param("ssssi", $type, $penerima, $pemohon, $memo, $id);
            if($stmt_update->execute()){
                $newData = [
                    "type"          => $type,
                    "penerima"      => $penerima,
                    "pemohon"       => $pemohon,
                    "memo"          => $memo
                ];
                logActivity(
                    $konek,
                    $_SESSION['Employee_ID'],     // id user yang sedang login
                    "update Vc Broken",                    // jenis aksi
                    "vocher_batch",                 // nama tabel
                    $id,         // ID data
                    json_encode($oldData),       // old_value
                    json_encode($newData)  // new_value
                );
                $konek->commit();
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
            $stmt_update->close();
        } catch (Exception $e){
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])){

    if($_POST['aksi'] === 'tambah_jenisTiket'){
        $jenis = trim($_POST['judul']?? '');

        $jenis   = mb_strtoupper($jenis, 'UTF-8');
        
        $stmt = $konek->prepare("INSERT INTO type_tiket (nama_tiket) VALUES(?)");
        $stmt->bind_param("s", $jenis);
        if($stmt->execute()){
            $newData = [
                "nama_tiket" => $jenis
            ];

            logActivity(
                $konek,
                $_SESSION['Employee_ID'],     // id user yang sedang login
                "add",                    // jenis aksi
                "type_tiket",           // nama tabel
                $jenis,                   // ID data
                '',                     // old_value (karena INSERT)
                json_encode($newData)     // new_value
            );
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
        $stmt->close();
        exit;
    }

    if($_POST['aksi'] === 'update_jenisTiket'){
        $idJenis = trim($_POST['idJenis']);
        $judul = trim($_POST['upJudul']);

        $stmt_cek = $konek->prepare("SELECT nama_tiket FROM type_tiket WHERE id = ?");
        $stmt_cek->bind_param("i", $idJenis);
        $stmt_cek->execute();
        $result_cek = $stmt_cek->get_result();
        $oldData = $result_cek->fetch_assoc();
        $stmt_cek->close();

        if(!$oldData){
            echo json_encode(['status' => 'error']);
            exit;
        }

        if($oldData['nama_tiket'] === $judul){
            echo json_encode(['status' => 'nochange']);
            exit;
        }
        $judul = mb_strtoupper($judul, 'UTF-8');

        // Update data
        $stmt_update = $konek->prepare("UPDATE type_tiket SET nama_tiket = ? WHERE id = ?");
        $stmt_update->bind_param("si", $judul, $idJenis);
        if($stmt_update->execute()){
            logActivity(
                $konek,
                $_SESSION['Employee_ID'],     // id user yang sedang login
                "update",                    // jenis aksi
                "type_tiket",               // nama tabel
                $idJenis,                    // ID data
                json_encode($oldData),       // old_value
                json_encode(['nama_tiket'=>$judul])  // new_value
            );
            echo json_encode(['status' => 'success']);
            exit;
        } else {
            echo json_encode(['status' => 'error']);
        }
        $stmt_update->close();
        exit;
    }

    if($_POST['aksi'] === 'record_pengunjung'){
        $namaTiket = trim($_POST['type']);
        $jumlah = trim($_POST['qty']);
        $namaPengunjung = trim($_POST['customer_name']);
        $date = date("Y-m-d H:i:s");
        $user = $_SESSION['name'];

        try{
            $konek->begin_transaction();
            $stmt = $konek->prepare("INSERT INTO general_journal_online (journal_name, qty, customer_name, user, tgl_kunjungan)
                                    VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $namaTiket, $jumlah, $namaPengunjung, $user, $date);
            if($stmt->execute()){
                $newData = [
                    "journal_name" => $namaTiket,
                    "qty" => $jumlah,
                    "customer_name" => $namaPengunjung,
                    "user" => $user,
                    "tgl_kunjungan" => $date
                ];
                logActivity(
                    $konek,
                    $_SESSION['Employee_ID'],     // id user yang sedang login
                    "add record pengunjung",                    // jenis aksi
                    "general_journal_online",                 // nama tabel
                    $stmt->insert_id,         // ID data
                    '',       // old_value (karena INSERT)
                    json_encode($newData)  // new_value
                );
                $konek->commit();
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        } CATCH (Exception $e){
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])){
    if($_POST['aksi'] === 'update_expired'){
        $id = trim($_POST['idBooklet']);
        $exp = trim($_POST['expired']);
        $ambil = trim($_POST['pengambilan']);

        if(empty($id)){
            echo json_encode(['status'=>'error']);
            exit;
        }

        $stmtCek = $konek->prepare("SELECT berlaku, tgl_pengambilan FROM booklet WHERE idbooklet = ?");
        $stmtCek->bind_param("i", $id);
        $stmtCek->execute();
        $resultCek = $stmtCek->get_result();
        $oldData = $resultCek->fetch_assoc();
        $stmtCek->close();

        if(!$oldData){
            echo json_encode(['status' => 'error']);
            exit;
        }

        if($oldData['berlaku'] === $exp){
            echo json_encode(['status' => 'nochange']);
            exit;
        }

        try {
            $konek->begin_transaction();

            // Hapus data vocher terkait batch
            $stmt_update = $konek->prepare("UPDATE booklet SET berlaku = ? WHERE idbooklet = ?");
            $stmt_update->bind_param("si", $exp, $id);
            if($stmt_update->execute()){
                $newData = [
                    "berlaku" => $exp
                ];
                logActivity(
                    $konek,
                    $_SESSION['Employee_ID'],     // id user yang sedang login
                    "update expired",                    // jenis aksi
                    "booklet",                 // nama tabel
                    $id,         // ID data
                    json_encode($oldData),       // old_value
                    json_encode($newData)  // new_value
                );
                $konek->commit();
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
            $stmt_update->close();
        } catch (Exception $e) {
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    if($_POST['aksi'] === 'ambil_booklet'){
        $kode = trim($_POST['kdAmbil']);
        $instansi = trim($_POST['instansi']);
        $pM = trim($_POST['marketing']);
        $key = trim($_POST['key']);
        $numberSt = trim($_POST['numberSt']);
        $numberEnd = trim($_POST['numberEnd']);
        $expired = trim($_POST['expired']);
        $date = date("Y-m-d H:i:s");

        if ((int)$numberSt > (int)$numberEnd) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor awal tidak boleh lebih besar dari nomor akhir'
            ]);
            exit;
        }

        $stmt_cek = $konek->prepare("SELECT booklet_no FROM booklet WHERE CAST(booklet_no AS UNSIGNED) BETWEEN ? AND ?
                                    AND (marketing_id IS NOT NULL AND marketing_id <> '' AND marketing_id <> '-')
                                    AND (journal_number IS NOT NULL AND journal_number <> '' AND journal_number <> '-')");
        $stmt_cek->bind_param('ii', $numberSt, $numberEnd);
        $stmt_cek->execute();
        $result = $stmt_cek->get_result();
        $usedNumbers = [];

        while ($row = $result->fetch_assoc()) {
            $usedNumbers[] = $row['booklet_no'];
        }

        if(strtolower($key) === "wk"){
            $marketing = $pM;
            $vendor_name = "WK";
        } else {
            $marketing = $key;
            $vendor_name = $pM;
        }
        try {
            $konek->begin_transaction();

            $stmt_update = $konek->prepare("UPDATE booklet SET marketing_id = ?, berlaku =?, journal_number =?, vendor_name =?, tgl_pengambilan =?
                                            WHERE CAST(booklet_no AS UNSIGNED) BETWEEN ? AND ?
                                            AND (marketing_id IS NULL OR marketing_id = '' OR marketing_id = '-')
                                            AND (journal_number IS NULL OR journal_number ='' OR journal_number = '-')
                                            AND (vendor_name IS NULL OR vendor_name = '' OR vendor_name = '-')");
            $stmt_update->bind_param("sssssii", $marketing, $expired, $kode, $vendor_name, $date, $numberSt, $numberEnd);
            if($stmt_update->execute()){
                $newData = [
                    "Marketing"             => $marketing,
                    "berlaku"               => $expired,
                    "kode pengambilan"      => $kode,
                    "instansi"              => $vendor_name
                ];
                logActivity(
                    $konek,
                    $_SESSION['Employee_ID'],
                    "pengambilan",
                    "booklet",
                    $kode,
                    '',
                    json_encode($newData)
                );
                $totalROw = $stmt_update->affected_rows;
                $konek->commit();
                echo json_encode([
                    'status' => 'success',
                    'updated' => $totalROw,
                    'bentrok' => $usedNumbers
                    ]);
                exit;
            } else {
                echo json_encode([
                'status' => 'error',
                'message' => 'Data gagal terinput'
                ]);
            }
            $stmt_update->close();
        } catch (Exception $e){
            $konek->rollback();
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        exit;
    }

    if ($_POST['aksi'] === 'hitung_booklet') {

        $numberSt  = trim($_POST['numberSt']);
        $numberEnd = trim($_POST['numberEnd']);

        //ALIDASI WAJIB (jangan percaya frontend)
        if (!is_numeric($numberSt) || !is_numeric($numberEnd)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor harus berupa angka'
            ]);
            exit;
        }

        $numberSt  = (int)$numberSt;
        $numberEnd = (int)$numberEnd;
        //VALIDASI RANGE (SAMA DENGAN FRONTEND)
        if ($numberSt > $numberEnd) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Nomor awal tidak boleh lebih besar dari nomor akhir'
            ]);
            exit;
        }

        //BATASI RANGE (optional tapi recommended)
        if (($numberEnd - $numberSt) > 1000) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Range terlalu besar (maksimal 1000)'
            ]);
            exit;
        }

        // total
        $total = $numberEnd - $numberSt + 1;
        // hitung yang masih kosong
        $stmt = $konek->prepare("SELECT COUNT(*) as kosong
            FROM booklet
            WHERE CAST(booklet_no AS UNSIGNED) BETWEEN ? AND ?
            AND (marketing_id IS NULL OR marketing_id = '')
            AND (journal_number IS NULL OR journal_number = '')
        ");

        $stmt->bind_param('ii', $numberSt, $numberEnd);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();
        $kosong = (int)$result['kosong'];

        echo json_encode([
            'status' => 'success',
            'total' => $total,
            'tersedia' => $kosong,
            'terpakai' => $total - $kosong
        ]);
        exit;
    }

    if ($_POST['aksi'] === 'get_booklet_range') {

        $kode = $_POST['kode'];
        $stmt = $konek->prepare("SELECT booklet_no, marketing_id, tgl_pengambilan, vendor_name
            FROM booklet
            WHERE journal_number = ?
            ORDER BY booklet_no + 0 ASC
        ");

        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $result = $stmt->get_result();

        $numbers = [];
        $info = [];

        while ($row = $result->fetch_assoc()) {
            $numbers[] = (int)$row['booklet_no'];
            $info = $row; // ambil satu saja (semua sama)
        }

        $total = count($numbers);

        // fungsi grouping range
       $ranges = [];
        if (!empty($numbers)) {
            $start = $numbers[0];
            $prev  = $numbers[0];

            for ($i = 1; $i < count($numbers); $i++) {
                if ($numbers[$i] == $prev + 1) {
                    $prev = $numbers[$i];
                } else {
                    $ranges[] = [$start, $prev];
                    $start = $numbers[$i];
                    $prev  = $numbers[$i];
                }
            }

            $ranges[] = [$start, $prev];
        }

        if($info['vendor_name'] === "WK"){
            $info['marketing_id'] = substr($info['marketing_id'], 7);
        }

        echo json_encode([
            'status' => 'success',
            'kode' => $kode,
            'marketing' => $info['marketing_id'] ?? '',
            'tanggal' => $info['tgl_pengambilan'] ?? '',
            'total' => $info['total'] ?? '',
            'ranges' => $ranges
        ]);

        exit;
    }
}

function logActivity($konek, $user_id, $action, $table_name, $record_id, $old_value = null, $new_value = null){
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $created_at = date("Y-m-d H:i:s");

    $stmt = $konek->prepare("INSERT INTO log_vocher
        (user_id, action, table_name, record_id, old_value, new_value, ip_address, user_agent, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("sssssssss", 
        $user_id, 
        $action,
        $table_name,
        $record_id,
        $old_value,
        $new_value,
        $ip_address,
        $user_agent,
        $created_at
    );

    $stmt->execute();
    $stmt->close();
}


?>