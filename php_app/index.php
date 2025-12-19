<?php
require 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Home</title>
    <link rel="stylesheet" href="/static/style.css">
</head>
<body>
    <!-- HEADER -->
    <?php include 'header.php';?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hud-ring r1"></div>
        <div class="hud-ring r2"></div>

        <div class="hero-content">
            <div class="subtitle">/// WORDS INITIALIZED v9.0</div>
            <div class="glitch-wrapper">
                DOMINATE THE<br>
                <span style="color: var(--droid-green);">GAMING REALM</span>
            </div>
            <p style="color: #aaa; margin-bottom: 40px; font-size: 1.1rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Access the DroidGames network. High-performance browser gaming. Zero latency. Skill Builder.
            </p>
            <button class="primary-btn" onclick="document.getElementById('games').scrollIntoView({behavior: 'smooth'})">
                EXECUTE XO
            </button>
        </div>
    </section>
</body>
</html>