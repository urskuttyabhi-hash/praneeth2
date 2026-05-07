<?php
require_once 'db.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'Report ID required']);
    exit();
}

$report_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'user';

// Fetch report details
if ($user_role == 'admin') {
    $query = "SELECT * FROM harassment_reports WHERE id = $report_id";
} else {
    $query = "SELECT * FROM harassment_reports WHERE id = $report_id AND user_id = $user_id";
}

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $report = mysqli_fetch_assoc($result);
    echo json_encode(['success' => true, 'report' => $report]);
} else {
    echo json_encode(['success' => false, 'error' => 'Report not found']);
}
?>