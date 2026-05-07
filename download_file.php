<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['file'])) {
    die("No file specified.");
}

$filename = basename($_GET['file']);
$filepath = 'uploads/' . $filename;

// Security: Check if file belongs to current user
$user_id = $_SESSION['user_id'];
if (!strpos($filename, "user_{$user_id}_") && $filename != 'upload_log.txt' && $filename != 'deletion_log.txt') {
    die("You don't have permission to download this file.");
}

if (file_exists($filepath)) {
    // Set headers for download
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    
    // Clear output buffer
    ob_clean();
    flush();
    
    // Read file and output to browser
    readfile($filepath);
    exit();
} else {
    die("File not found.");
}
?>