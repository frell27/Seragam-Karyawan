<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/KaryawanController.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'karyawan') {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access!'
    ]);
    exit;
}

$controller = new KaryawanController();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if(empty($data['karyawan_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'ID karyawan tidak boleh kosong!'
        ]);
        exit;
    }

    $result = $controller->ambilSeragam($data['karyawan_id']);
    echo json_encode($result);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}

