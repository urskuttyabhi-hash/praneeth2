<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's reports
$reports_query = "SELECT * FROM reports WHERE user_id = $user_id ORDER BY created_at DESC";
$reports_result = mysqli_query($conn, $reports_query);
$total_reports = mysqli_num_rows($reports_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stop Online Harassment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .nav {
            background: #34495e;
            padding: 15px;
            text-align: center;
        }
        .nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
            display: inline-block;
            border-radius: 5px;
        }
        .nav a:hover {
            background: #2c3e50;
        }
        .nav span {
            color: #ecf0f1;
            margin-left: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .welcome-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .welcome-box h2 {
            margin-bottom: 10px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #3498db;
        }
        .stat-label {
            color: #666;
            margin-top: 10px;
        }
        .reports-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .reports-box h3 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            color: #2c3e50;
        }
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending {
            background: #f39c12;
            color: white;
        }
        .status-resolved {
            background: #27ae60;
            color: white;
        }
        .btn {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        .btn:hover {
            background: #c0392b;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        @media (max-width: 768px) {
            .nav a { display: inline-block; margin: 5px; font-size: 12px; padding: 6px 10px; }
            th, td { padding: 8px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛡️ Stop Online Harassment</h1>
    </div>
    
    <div class="nav">
        <a href="index.php">Home</a>
        <a href="type.php">Types</a>
        <a href="precautions.php">Precautions</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="harassment.php">Report</a>
        <a href="logout.php">Logout</a>
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
    </div>
    
    <div class="container">
        <div class="welcome-box">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! 👋</h2>
            <p>You're not alone. We're here to support you.</p>
            <a href="harassment.php" class="btn">+ Report New Harassment</a>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_reports; ?></div>
                <div class="stat-label">Total Reports</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Support Available</div>
            </div>
        </div>
        
        <div class="reports-box">
            <h3>📋 Your Reports</h3>
            
            <?php if($total_reports > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Platform</th>
                            <th>Incident Date</th>
                            <th>Status</th>
                            <th>Reported On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($reports_result)): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['harassment_type']); ?></td>
                                <td><?php echo htmlspecialchars($row['platform'] ?: 'Not specified'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['incident_date'])); ?></td>
                                <td>
                                    <span class="status status-<?php echo $row['status']; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>📭 You haven't submitted any reports yet.</p>
                    <p>Remember, reporting harassment is the first step toward getting help.</p>
                    <a href="harassment.php" class="btn">Report Harassment Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Stop Online Harassment. All rights reserved.</p>
        <p>Need immediate help? Call 988 - Suicide & Crisis Lifeline</p>
    </div>
</body>
</html>