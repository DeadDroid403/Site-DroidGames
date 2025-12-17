<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Home</title>
    <!-- Clean, futuristic fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="logo">
            <div class="status-dot"></div>
            DROID<span>GAMES</span>
        </div>
        
        <nav>
            <ul class="nav-links">
                <li><a href="#" class="active">Home</a></li>
                <li><a href="games.php">Games</a></li>
                <li><a href="#leaderboard">Rankings</a></li>
                <li><a href="#market">Market</a></li>
            </ul>
        </nav>

        <div class="profile-badge">
            <span style="font-family: 'Share Tech Mono'">ID: 884-X</span>
            <div style="width: 20px; height: 20px; background: var(--droid-green); clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></div>
        </div>
    </header>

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
    <script src="static/script.js"></script>
</body>
</html>