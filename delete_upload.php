<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
}

$filename = isset($_POST['filename']) ? basename($_POST['filename']) : null;

if (!$filename) {
    echo json_encode(['success' => false, 'error' => 'No filename specified']);
    exit();
}

// Security: Check if file belongs to current user
$user_id = $_SESSION['user_id'];
if (!strpos($filename, "user_{$user_id}_")) {
    echo json_encode(['success' => false, 'error' => 'Permission denied']);
    exit();
}

$filepath = 'uploads/' . $filename;

if (file_exists($filepath)) {
    if (unlink($filepath)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete file']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'File not found']);
}
?>