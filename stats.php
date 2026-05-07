<?php
require_once 'db.php';

header('Content-Type: application/json');

$report_count = 0;
$user_count = 0;

// Get report count
$report_query = "SELECT COUNT(*) as count FROM harassment_reports";
$report_result = mysqli_query($conn, $report_query);
if ($report_result) {
    $report_count = mysqli_fetch_assoc($report_result)['count'];
}

// Get user count
$user_query = "SELECT COUNT(*) as count FROM users";
$user_result = mysqli_query($conn, $user_query);
if ($user_result) {
    $user_count = mysqli_fetch_assoc($user_result)['count'];
}

echo json_encode([
    'reportCount' => $report_count,
    'userCount' => $user_count
]);
?>