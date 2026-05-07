<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Precautions - Stop Online Harassment</title>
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
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .section {
            background: white;
            margin-bottom: 25px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        .section ul {
            list-style: none;
            padding-left: 0;
        }
        .section li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }
        .section li:before {
            content: "✓";
            color: #27ae60;
            position: absolute;
            left: 0;
            font-weight: bold;
        }
        .emergency {
            background: #fdecea;
            border-left: 4px solid #e74c3c;
        }
        .emergency h3 {
            border-bottom-color: #e74c3c;
            color: #c0392b;
        }
        .emergency li:before {
            content: "📞";
            color: #e74c3c;
        }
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
        <h2>🛡️ Safety Precautions & Guidelines</h2>
        
        <div class="section">
            <h3>📝 General Online Safety Tips</h3>
            <ul>
                <li>Use strong, unique passwords for each account</li>
                <li>Enable two-factor authentication whenever possible</li>
                <li>Be careful about what personal information you share online</li>
                <li>Regularly review your privacy settings on social media</li>
                <li>Trust your instincts - if something feels wrong, it probably is</li>
                <li>Save evidence of harassment (screenshots, messages, emails)</li>
                <li>Don't engage with harassers - block and report them instead</li>
                <li>Reach out to friends, family, or professionals for support</li>
            </ul>
        </div>
        
        <div class="section">
            <h3>⚠️ If You're Being Harassed</h3>
            <ul>
                <li>Document everything - save screenshots and record dates/times</li>
                <li>Block the harasser on all platforms immediately</li>
                <li>Report the behavior to the platform's safety team</li>
                <li>Tell someone you trust about what's happening</li>
                <li>Change your passwords and update privacy settings</li>
                <li>Consider taking a break from social media</li>
                <li>Seek professional help if feeling anxious or depressed</li>
            </ul>
        </div>
        
        <div class="section">
            <h3>📸 How to Document Evidence</h3>
            <ul>
                <li>Take screenshots of all harassing messages and posts</li>
                <li>Record timestamps and dates of each incident</li>
                <li>Save usernames and profile information of the harasser</li>
                <li>Keep a log of all interactions and responses</li>
                <li>Save any emails or direct messages received</li>
                <li>Don't delete anything - it could be important evidence</li>
            </ul>
        </div>
        
        <div class="section">
            <h3>🛡️ Protecting Your Privacy</h3>
            <ul>
                <li>Use a virtual private network (VPN) for anonymous browsing</li>
                <li>Don't share your location in real-time on social media</li>
                <li>Use different usernames for different platforms</li>
                <li>Be cautious about what you post in public forums</li>
                <li>Regularly Google yourself to see what information is public</li>
                <li>Remove personal information from people search sites</li>
            </ul>
        </div>
        
        <div class="section">
            <h3>👥 Supporting Someone Who's Being Harassed</h3>
            <ul>
                <li>Listen without judgment and believe their experience</li>
                <li>Ask what they need and how you can help</li>
                <li>Help them document evidence if they're overwhelmed</li>
                <li>Check in regularly to see how they're doing</li>
                <li>Encourage them to seek professional support if needed</li>
                <li>Respect their decisions about how to handle the situation</li>
            </ul>
        </div>
        
        <div class="section emergency">
            <h3>🚨 Emergency Resources</h3>
            <ul>
                <li><strong>If you're in immediate danger:</strong> Call 911 (or your local emergency number)</li>
                <li><strong>National Suicide Prevention Lifeline:</strong> 988</li>
                <li><strong>Crisis Text Line:</strong> Text HOME to 741741</li>
                <li><strong>National Domestic Violence Hotline:</strong> 1-800-799-7233</li>
                <li><strong>Cyber Civil Rights Initiative:</strong> 1-844-878-2274</li>
                <li><strong>RAINN (Sexual Assault Hotline):</strong> 1-800-656-4673</li>
            </ul>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2024 Stop Online Harassment. All rights reserved.</p>
        <p>Remember: You are not alone. Help is available 24/7.</p>
    </div>
</body>
</html>