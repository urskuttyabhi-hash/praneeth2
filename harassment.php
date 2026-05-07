<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $harassment_type = mysqli_real_escape_string($conn, $_POST['harassment_type']);
    $platform = mysqli_real_escape_string($conn, $_POST['platform']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $incident_date = mysqli_real_escape_string($conn, $_POST['incident_date']);
    
    // Validation
    if (empty($harassment_type)) {
        $error = "Please select a harassment type.";
    } elseif (empty($description)) {
        $error = "Please provide a description of the incident.";
    } elseif (empty($incident_date)) {
        $error = "Please select the incident date.";
    } elseif (strlen($description) < 10) {
        $error = "Please provide a more detailed description (minimum 10 characters).";
    } else {
        // Insert into database
        $insert_query = "INSERT INTO reports (user_id, harassment_type, platform, description, incident_date, status) 
                        VALUES ('$user_id', '$harassment_type', '$platform', '$description', '$incident_date', 'pending')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "✓ Your report has been submitted successfully. We will review it shortly.";
            // Clear form data
            $_POST = array();
        } else {
            $error = "Failed to submit report: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Harassment - Stop Online Harassment</title>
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
            transition: background 0.3s;
        }
        .nav a:hover {
            background: #2c3e50;
        }
        .nav span {
            color: #ecf0f1;
            margin-left: 20px;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .report-form {
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .note {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }
        .required {
            color: #e74c3c;
        }
        select, input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            font-family: inherit;
        }
        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
        }
        textarea {
            resize: vertical;
            min-height: 150px;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background: #c0392b;
        }
        .error {
            background: #f2dede;
            color: #a94442;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #a94442;
        }
        .success {
            background: #dff0d8;
            color: #3c763d;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #3c763d;
        }
        .info-box {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            border-left: 4px solid #3498db;
        }
        .info-box ul {
            margin-left: 20px;
            margin-top: 10px;
        }
        .info-box li {
            margin: 8px 0;
        }
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        @media (max-width: 768px) {
            .nav a { display: inline-block; margin: 5px; font-size: 14px; padding: 8px 12px; }
            .report-form { padding: 20px; }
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
        <div class="report-form">
            <h2>📢 Report Online Harassment</h2>
            <p class="note">Your report will be kept confidential. We're here to help you.</p>
            
            <?php if($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="error">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="info-box">
                <strong>📝 Before you report:</strong>
                <ul>
                    <li>Save screenshots of the harassment as evidence</li>
                    <li>Note down usernames, dates, and times</li>
                    <li>Don't delete any messages or content</li>
                    <li>Block the harasser if you haven't already</li>
                </ul>
            </div>
            
            <form method="POST" action="" id="reportForm">
                <div class="form-group">
                    <label>Type of Harassment <span class="required">*</span></label>
                    <select name="harassment_type" required>
                        <option value="">-- Select type of harassment --</option>
                        <option value="Cyberbullying">Cyberbullying</option>
                        <option value="Trolling">Trolling</option>
                        <option value="Doxxing">Doxxing</option>
                        <option value="Impersonation">Impersonation</option>
                        <option value="Stalking">Stalking</option>
                        <option value="Hate Speech">Hate Speech</option>
                        <option value="Sexual Harassment">Sexual Harassment</option>
                        <option value="Threats">Threats</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Platform/Social Media</label>
                    <input type="text" name="platform" placeholder="e.g., Facebook, Twitter, Instagram, WhatsApp, Email" 
                           value="<?php echo isset($_POST['platform']) ? htmlspecialchars($_POST['platform']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Incident Date <span class="required">*</span></label>
                    <input type="date" name="incident_date" required 
                           value="<?php echo isset($_POST['incident_date']) ? $_POST['incident_date'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Description of Harassment <span class="required">*</span></label>
                    <textarea name="description" placeholder="Please describe what happened in detail...&#10;&#10;Include:&#10;• What exactly happened?&#10;• Who was involved (usernames)?&#10;• When did it happen?&#10;• How did it affect you?" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <button type="submit">Submit Report →</button>
            </form>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Stop Online Harassment. All rights reserved.</p>
        <p>Need immediate help? Call 988 - Suicide & Crisis Lifeline</p>
    </div>
    
    <script>
        // Form validation
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            const harassmentType = document.querySelector('select[name="harassment_type"]');
            const description = document.querySelector('textarea[name="description"]');
            const incidentDate = document.querySelector('input[name="incident_date"]');
            
            if (!harassmentType.value) {
                e.preventDefault();
                alert('Please select a type of harassment');
                harassmentType.focus();
                return false;
            }
            
            if (description.value.trim().length < 10) {
                e.preventDefault();
                alert('Please provide a more detailed description (minimum 10 characters)');
                description.focus();
                return false;
            }
            
            if (!incidentDate.value) {
                e.preventDefault();
                alert('Please select the incident date');
                incidentDate.focus();
                return false;
            }
            
            if (confirm('Are you sure you want to submit this report? Your information will be kept confidential.')) {
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>