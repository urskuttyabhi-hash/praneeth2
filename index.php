<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stop Online Harassment - Home</title>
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
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 80px 20px;
            margin: 30px;
            border-radius: 15px;
        }
        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
        }
        .btn {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
            transition: background 0.3s;
            margin: 0 10px;
        }
        .btn:hover {
            background: #c0392b;
        }
        .btn-green {
            background: #27ae60;
        }
        .btn-green:hover {
            background: #229954;
        }
        .features {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 40px;
            gap: 30px;
        }
        .feature-card {
            background: white;
            width: 300px;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 50px;
            margin-bottom: 20px;
        }
        .feature-card h3 {
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .feature-card p {
            color: #666;
            line-height: 1.6;
        }
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .hero p { font-size: 16px; }
            .btn { display: block; margin: 10px auto; width: 200px; }
            .nav a { display: inline-block; margin: 5px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛡️ Stop Online Harassment</h1>
        <p>Your Safety Matters</p>
    </div>
    
    <div class="nav">
        <a href="index.php">Home</a>
        <a href="type.php">Harassment Types</a>
        <a href="precautions.php">Precautions</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="harassment.php">Report</a>
            <a href="logout.php">Logout</a>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
    
    <div class="hero">
        <h1>Stand Against Online Harassment</h1>
        <p>You are not alone. Together we can create a safer digital space.</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn">Get Started</a>
            <a href="login.php" class="btn btn-green">Login</a>
        <?php else: ?>
            <a href="harassment.php" class="btn">Report Harassment</a>
            <a href="precautions.php" class="btn btn-green">Safety Tips</a>
        <?php endif; ?>
    </div>
    
    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">📢</div>
            <h3>Report Harassment</h3>
            <p>Confidentially report instances of online harassment with evidence. Your safety is our priority.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⚖️</div>
            <h3>Know Your Rights</h3>
            <p>Learn about different types of harassment and legal protections available to you.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>Safety Tips</h3>
            <p>Get practical advice to protect yourself online and stay safe from harassment.</p>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Stop Online Harassment. All rights reserved.</p>
        <p>Need immediate help? Call 988 - Suicide & Crisis Lifeline</p>
    </div>
</body>
</html>