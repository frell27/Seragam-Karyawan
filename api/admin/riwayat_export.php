<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo 'Unauthorized';
    exit;
}

require_once __DIR__ . '/../../controllers/AdminController.php';

$controller = new AdminController();
$result = $controller->getRiwayatPengambilan();

if(!$result['success']) {
    http_response_code(500);
    echo 'Gagal mengambil data riwayat.';
    exit;
}

$filename = 'riwayat_pengambilan_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

fputcsv($output, [
    'Tanggal & Waktu',
    'Kode Karyawan',
    'Nama Karyawan',
    'Divisi',
    'Nama Seragam',
    'Ukuran',
    'Keterangan'
]);

foreach($result['data'] as $row) {
    fputcsv($output, [
        date('d/m/Y H:i', strtotime($row['tanggal_ambil'])),
        $row['kode_karyawan'],
        $row['nama'],
        $row['divisi'],
        $row['nama_seragam'],
        $row['ukuran'],
        $row['keterangan']
    ]);
}

fclose($output);
exit;




