<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle report deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $report_id = $_GET['delete'];
    $delete_query = "DELETE FROM harassment_reports WHERE id = '$report_id' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        $success = "Report deleted successfully!";
    } else {
        $error = "Failed to delete report: " . mysqli_error($conn);
    }
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total count
$count_query = "SELECT COUNT(*) as total FROM harassment_reports WHERE user_id = '$user_id'";
$count_result = mysqli_query($conn, $count_query);
$total_count = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_count / $limit);

// Fetch reports
$query = "SELECT * FROM harassment_reports WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT $offset, $limit";
$reports_result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports - Stop Online Harassment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo h1 {
            font-size: 1.5rem;
        }
        .nav a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            margin: 0 5px;
            border-radius: 5px;
            transition: background 0.3s;
            display: inline-block;
        }
        .nav a:hover {
            background: rgba(255,255,255,0.2);
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #3498db;
        }
        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }
        .success {
            background: #dff0d8;
            color: #3c763d;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #3c763d;
        }
        .error {
            background: #f2dede;
            color: #a94442;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #a94442;
        }
        .reports-table {
            background: white;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-pending {
            background: #f39c12;
            color: white;
        }
        .status-reviewing {
            background: #3498db;
            color: white;
        }
        .status-resolved {
            background: #27ae60;
            color: white;
        }
        .status-rejected {
            background: #e74c3c;
            color: white;
        }
        .btn-view, .btn-delete {
            padding: 0.3rem 0.8rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.8rem;
            margin: 0 0.2rem;
            display: inline-block;
        }
        .btn-view {
            background: #3498db;
            color: white;
        }
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            background: white;
            border-radius: 5px;
            text-decoration: none;
            color: #3498db;
        }
        .pagination a:hover {
            background: #3498db;
            color: white;
        }
        .pagination .current {
            background: #3498db;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
        }
        .empty-state p {
            color: #666;
            margin-bottom: 1rem;
        }
        .btn {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #c0392b;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            width: 90%;
            max-width: 600px;
            border-radius: 10px;
            position: relative;
            max-height: 80%;
            overflow-y: auto;
        }
        .close {
            position: absolute;
            right: 1rem;
            top: 0.5rem;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }
        .close:hover {
            color: #333;
        }
        .detail-row {
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.3rem;
        }
        .detail-value {
            color: #666;
            line-height: 1.6;
        }
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            .nav {
                margin-top: 15px;
            }
            .nav a {
                display: inline-block;
                margin: 5px;
            }
            th, td {
                padding: 0.5rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <h1>🛡️ Stop Online Harassment</h1>
            </div>
            <div class="nav">
                <a href="index.php">Home</a>
                <a href="type.php">Harassment Types</a>
                <a href="precautions.php">Precautions</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="harassment.php">Report</a>
                <a href="report.php">My Reports</a>
                <a href="logout.php">Logout</a>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            </div>
        </div>
    </div>
    
    <div class="container">
        <h2>📋 My Harassment Reports</h2>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_count; ?></div>
                <div class="stat-label">Total Reports</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php
                    $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM harassment_reports WHERE user_id = '$user_id' AND status = 'pending'"))['count'];
                    echo $pending;
                    ?>
                </div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php
                    $resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM harassment_reports WHERE user_id = '$user_id' AND status = 'resolved'"))['count'];
                    echo $resolved;
                    ?>
                </div>
                <div class="stat-label">Resolved</div>
            </div>
        </div>
        
        <?php if ($reports_result && mysqli_num_rows($reports_result) > 0): ?>
            <div class="reports-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Platform</th>
                            <th>Incident Date</th>
                            <th>Status</th>
                            <th>Reported On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($report = mysqli_fetch_assoc($reports_result)): ?>
                            <tr>
                                <td>#<?php echo $report['id']; ?></td>
                                <td><?php echo htmlspecialchars($report['harassment_type']); ?></td>
                                <td><?php echo htmlspecialchars($report['platform'] ?: 'Not specified'); ?></td>
                                <td><?php echo date('M d, Y', strtotime($report['incident_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $report['status']; ?>">
                                        <?php echo ucfirst($report['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                                <td>
                                    <a href="javascript:void(0)" onclick="viewReport(<?php echo $report['id']; ?>)" class="btn-view">View</a>
                                    <a href="?delete=<?php echo $report['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this report?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">« Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="current"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Next »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="empty-state">
                <p>📭 You haven't submitted any reports yet.</p>
                <p>Remember, reporting harassment is the first step toward getting help.</p>
                <a href="harassment.php" class="btn">+ Report Harassment Now</a>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Report View Modal -->
    <div id="reportModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Report Details</h2>
            <div id="reportDetails">
                <!-- Report details will be loaded here -->
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Stop Online Harassment. All rights reserved.</p>
        <p>Need help? Call 988 | Text HOME to 741741</p>
    </div>
    
    <script>
        function viewReport(reportId) {
            fetch('get_report.php?id=' + reportId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const report = data.report;
                        document.getElementById('reportDetails').innerHTML = `
                            <div class="detail-row">
                                <div class="detail-label">Report ID:</div>
                                <div class="detail-value">#${report.id}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Harassment Type:</div>
                                <div class="detail-value">${report.harassment_type}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Platform:</div>
                                <div class="detail-value">${report.platform || 'Not specified'}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Incident Date:</div>
                                <div class="detail-value">${report.incident_date}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Description:</div>
                                <div class="detail-value">${report.description.replace(/\n/g, '<br>')}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Status:</div>
                                <div class="detail-value">
                                    <span class="status-badge status-${report.status}">${report.status.toUpperCase()}</span>
                                </div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Reported On:</div>
                                <div class="detail-value">${new Date(report.created_at).toLocaleString()}</div>
                            </div>
                        `;
                        document.getElementById('reportModal').style.display = 'block';
                    } else {
                        alert('Failed to load report details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading report details');
                });
        }
        
        function closeModal() {
            document.getElementById('reportModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('reportModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>