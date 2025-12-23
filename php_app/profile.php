<?php
require 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Profile</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/game.css">
    <link rel="stylesheet" href="/static/stars.css">
</head>
<body>
    <?php include 'header.php';?>

    <div class="section-container" style="padding-top: 150px; text-align: center;">
        <h1 class="section-title">OPERATIVE <span>PROFILE</span></h1>
        
        <div class="tech-card" style="max-width: 600px; margin: 40px auto; height: auto; padding: 30px;">
            <h2 style="color: white; font-family: 'Orbitron';"><?php echo htmlspecialchars(strtoupper($_SESSION['username'])); ?></h2>
            <p style="color: #888; margin-bottom: 20px;">STATUS: <b><span style="color: var(--droid-green)">ONLINE</span><b></p>
            
            <a href="/logout.php" class="btn-launch" style="display: inline-block; text-decoration: none;">
                TERMINATE SESSION (LOGOUT)
            </a>
        </div>
    </div>
    <script src="/static/stars.js"></script>
</body>
</html>