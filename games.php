<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | System Active</title>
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
                <li><a href="/">Home</a></li>
                <li><a href="#" class="active">Games</a></li>
                <li><a href="#leaderboard">Rankings</a></li>
                <li><a href="#market">Market</a></li>
            </ul>
        </nav>

        <div class="profile-badge">
            <span style="font-family: 'Share Tech Mono'">ID: 884-X</span>
            <div style="width: 20px; height: 20px; background: var(--droid-green); clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%);"></div>
        </div>
    </header>

    <!-- GAMES GRID -->
    <section id="games" class="section-container">
        <div class="section-header">
            <div class="section-title">Active <span>Games</span></div>
            <div style="font-family: 'Share Tech Mono'; color: #666;">SERVER STATUS: <span style="color: var(--droid-green)">OPTIMAL</span></div>
        </div>
        
        <div class="games-grid">
            
            <!-- Card 1 -->
            <div class="tech-card">
                <div class="corner-accent c-tl"></div>
                <div class="corner-accent c-br"></div>
                <div class="card-visual">
                    <div style="font-size: 4rem; color: #333;">🔫</div>
                </div>
                <div class="card-body">
                    <div>
                        <div class="card-tags">FPS // COMPETITIVE</div>
                        <div class="card-title">CYBER RAID</div>
                        <p style="color: #666; font-size: 0.9rem;">Tactical 5v5 combat simulation.</p>
                    </div>
                    <button class="btn-launch">LAUNCH</button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="tech-card">
                <div class="corner-accent c-tl"></div>
                <div class="corner-accent c-br"></div>
                <div class="card-visual">
                    <div style="font-size: 4rem; color: #333;">🔫</div>
                </div>
                <div class="card-body">
                    <div>
                        <div class="card-tags">FPS // COMPETITIVE</div>
                        <div class="card-title">CYBER RAID</div>
                        <p style="color: #666; font-size: 0.9rem;">Tactical 5v5 combat simulation.</p>
                    </div>
                    <button class="btn-launch">LAUNCH</button>
                </div>
            </div>
        </div>
    </section>
    <script src="static/script.js"></script>
</body>
</html>