<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | System Intel</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/game.css">
    <link rel="stylesheet" href="/static/stars.css">
    <style>
        /* --- LOCAL OVERRIDES TO FIT SCREEN (Desktop) --- */
        .compact-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; 
            padding-top: 120px !important; 
            padding-left: 5% !important;
            padding-right: 5% !important;
            box-sizing: border-box;
            overflow: hidden; /* No scroll on Desktop */
        }

        .compact-header {
            margin-bottom: 20px !important; 
            border-bottom: 1px solid var(--border-color) !important;
            padding-bottom: 10px !important;
        }
        
        .section-title { font-size: 2rem !important; }

        /* Compact Intel Box */
        .intel-box {
            background: rgba(10, 15, 10, 0.9);
            border: 1px solid #333;
            border-left: 3px solid var(--droid-green);
            padding: 20px 30px; 
            margin-bottom: 20px; 
            position: relative;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }
        
        .intel-header {
            font-family: 'Teko';
            font-size: 1.8rem; 
            color: white;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px dashed #333;
            padding-bottom: 5px;
        }

        .intel-text {
            font-family: 'Share Tech Mono';
            color: #ccc;
            line-height: 1.5; 
            font-size: 0.95rem; 
            text-align: justify;
        }

        /* Compact Tech Cards */
        .compact-card {
            min-height: 180px !important; 
            height: auto !important;
        }
        .compact-card .card-body { padding: 15px !important; }
        .compact-card .card-title { font-size: 1.5rem !important; margin-bottom: 5px !important; }

        /* --- MOBILE FIXES (Added This Section) --- */
        @media (max-width: 768px) {
            .compact-container {
                height: auto !important;       /* Allow page to grow */
                overflow-y: auto !important;   /* Enable scrolling */
                padding-top: 100px !important; /* Adjust top padding */
                padding-bottom: 40px !important;
            }
            
            /* Force the grid to stack vertically on mobile */
            .games-grid {
                display: flex !important;      /* Override Grid */
                flex-direction: column !important;
                gap: 20px !important;
            }
            
            /* Remove inline style restrictions if any */
            .games-grid[style] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php';?>

    <section class="section-container compact-container">
        
        <div class="section-header compact-header">
            <div class="section-title">System <span>Intel</span></div>
            <div style="font-family: 'Share Tech Mono'; color: #666; font-size: 0.9rem;">CLASSIFICATION: <span style="color: var(--droid-green)">PUBLIC</span></div>
        </div>

        <div style="max-width: 900px; width: 100%; margin: 0 auto;">
            
            <div class="intel-box zoomInUp">
                <div class="intel-header">Mission Protocol</div>
                <p class="intel-text">
                    <strong style="color: white;">DroidGames</strong> is not merely a gaming platform; it is a digital training ground for the elite. In an era where data is the ultimate currency, we provide the simulation environment necessary to sharpen your cognitive reflexes.
                    <br><br>
                    Whether you are decrypting complex algorithms or engaging in competitive warfare, DroidGames tracks your evolution from a <span style="color: var(--droid-green);">Rookie</span> to a <span style="color: var(--droid-green);">Cyber God</span>.
                </p>
            </div>

            <div class="games-grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                
                <div class="tech-card compact-card zoomInUp" style="animation-delay: 0.2s;">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>
                    
                    <div class="card-body">
                        <div>
                            <div class="card-tags">CORE // ARCHITECTURE</div>
                            <div class="card-title">THE SYSTEM</div>
                            <p style="color: #888; font-family: 'Share Tech Mono'; line-height: 1.4; font-size: 0.85rem;">
                                Forged on a robust PHP/MySQL neural network. Optimized for zero-latency execution and military-grade security.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="tech-card compact-card zoomInUp" style="animation-delay: 0.4s;">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>
                    
                    <div class="card-body">
                        <div>
                            <div class="card-tags">OPERATIVE // CREATOR</div>
                            <div class="card-title">THE ARCHITECT</div>
                            <p style="color: #888; font-family: 'Share Tech Mono'; line-height: 1.4; font-size: 0.85rem;">
                                Designed by one mind, forged in code. The future is built one function at a time.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <script src="/static/stars.js"></script>
</body>
</html>