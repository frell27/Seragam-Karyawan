<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../controllers/AdminController.php';

// Check admin authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access!'
    ]);
    exit;
}

$controller = new AdminController();
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $result = $controller->getAllKaryawan();
        echo json_encode($result);
        break;

    case 'POST':
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $result = $controller->createKaryawan($data);
        echo json_encode($result);
        break;

    case 'PUT':
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        $result = $controller->updateKaryawan($data);
        echo json_encode($result);
        break;

    case 'DELETE':
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        if(isset($data['id'])) {
            $result = $controller->deleteKaryawan($data['id']);
            echo json_encode($result);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ID tidak ditemukan!'
            ]);
        }
        break;

    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid request method!'
        ]);
}
