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

if($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $controller->getRiwayatPengambilan();
    echo json_encode($result);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}
