<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once __DIR__ . '/../controllers/KaryawanController.php';

$controller = new KaryawanController();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if(isset($data['kode_karyawan'])) {
        $result = $controller->scanBarcode($data['kode_karyawan']);
        echo json_encode($result);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Kode karyawan tidak ditemukan!'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}
