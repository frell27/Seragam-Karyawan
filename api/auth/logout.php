<?php
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Anda belum login.'
    ]);
    exit;
}

require_once __DIR__ . '/../../controllers/AuthController.php';

$controller = new AuthController();
$result = $controller->logout();

header('Content-Type: application/json');
echo json_encode($result);
