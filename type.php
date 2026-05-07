<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Types of Harassment - Stop Online Harassment</title>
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
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .type-card {
            background: white;
            margin-bottom: 20px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 5px solid;
            transition: transform 0.3s;
        }
        .type-card:hover {
            transform: translateX(5px);
        }
        .type-card h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .type-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .severity {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .critical {
            border-left-color: #e74c3c;
            background: #fff5f5;
        }
        .high {
            border-left-color: #e67e22;
            background: #fff8f0;
        }
        .medium {
            border-left-color: #f39c12;
            background: #fffef0;
        }
        .low {
            border-left-color: #27ae60;
            background: #f0fff4;
        }
        .badge-critical { background: #e74c3c; color: white; }
        .badge-high { background: #e67e22; color: white; }
        .badge-medium { background: #f39c12; color: white; }
        .badge-low { background: #27ae60; color: white; }
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
        @media (max-width: 768px) {
            .nav a { display: inline-block; margin: 5px; }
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
    
    <div class="container">
        <h2>Types of Online Harassment</h2>
        
        <div class="type-card critical">
            <h3>⚠️ Doxxing (Critical Risk)</h3>
            <p>Publishing someone's private information (address, phone number, etc.) online without their consent. This can lead to real-world harassment and danger.</p>
            <span class="severity badge-critical">Critical Risk</span>
        </div>
        
        <div class="type-card critical">
            <h3>⚠️ Stalking (Critical Risk)</h3>
            <p>Repeated unwanted contact, monitoring, or following someone online across different platforms. This creates fear and anxiety for the victim.</p>
            <span class="severity badge-critical">Critical Risk</span>
        </div>
        
        <div class="type-card critical">
            <h3>⚠️ Sexual Harassment (Critical Risk)</h3>
            <p>Unwanted sexual comments, advances, or sharing of explicit content without consent. This is a serious form of abuse.</p>
            <span class="severity badge-critical">Critical Risk</span>
        </div>
        
        <div class="type-card critical">
            <h3>⚠️ Threats (Critical Risk)</h3>
            <p>Direct threats of violence, harm, or intimidation against a person or their family. This requires immediate action.</p>
            <span class="severity badge-critical">Critical Risk</span>
        </div>
        
        <div class="type-card high">
            <h3>🔴 Cyberbullying (High Risk)</h3>
            <p>Repeated harmful behavior through digital devices including spreading rumors, posting hurtful comments, or sharing embarrassing photos.</p>
            <span class="severity badge-high">High Risk</span>
        </div>
        
        <div class="type-card high">
            <h3>🔴 Impersonation (High Risk)</h3>
            <p>Creating fake accounts or pretending to be someone else to damage their reputation or harass them.</p>
            <span class="severity badge-high">High Risk</span>
        </div>
        
        <div class="type-card high">
            <h3>🔴 Hate Speech (High Risk)</h3>
            <p>Attacks based on race, religion, gender, sexual orientation, or other protected characteristics.</p>
            <span class="severity badge-high">High Risk</span>
        </div>
        
        <div class="type-card low">
            <h3>🟢 Trolling (Low Risk)</h3>
            <p>Posting provocative or offensive comments online with the intent to upset someone or disrupt conversations.</p>
            <span class="severity badge-low">Low Risk</span>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Stop Online Harassment. All rights reserved.</p>
        <p>If you're experiencing harassment, you're not alone. Reach out for help.</p>
    </div>
</body>
</html>