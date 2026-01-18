<?php
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Comms Link</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/game.css">
    <link rel="stylesheet" href="/static/stars.css">
    <style>
        /* --- LOCAL OVERRIDES (Matches about.php) --- */
        
        .compact-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; 
            padding-top: 120px !important; 
            padding-left: 5% !important;
            padding-right: 5% !important;
            box-sizing: border-box;
            overflow: hidden; 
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
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .intel-text {
            font-family: 'Share Tech Mono';
            color: #ccc;
            line-height: 1.5; 
            font-size: 0.95rem; 
        }

        /* Clickable Contact Cards */
        .contact-card {
            min-height: 150px !important; 
            height: auto !important;
            cursor: pointer;
            text-decoration: none; /* For <a> tags */
            display: flex;
            flex-direction: column;
        }
        
        .contact-card:hover {
            border-color: var(--droid-green);
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(57, 255, 20, 0.2);
        }

        .contact-card .card-body {
            padding: 20px !important;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .contact-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--droid-green);
            text-shadow: 0 0 10px var(--droid-green);
        }

        .contact-label {
            font-family: 'Orbitron';
            font-size: 1.2rem;
            color: white;
            margin-bottom: 5px;
        }

        .contact-detail {
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
            color: #888;
        }

        /* --- MOBILE FIXES (Safe Version) --- */
        @media (max-width: 768px) {
            /* 1. Unlock height so you can scroll */
            .compact-container {
                height: auto !important;
                overflow-y: auto !important;
                display: block !important; /* Resets flex layout to avoid stretching */
                padding-top: 100px !important; /* Clear header */
                padding-bottom: 40px !important;
            }

            /* 2. Target the grid SPECIFICALLY on this page */
            /* We use !important to override the inline 'grid-template-columns: repeat(3...)' */
            .games-grid {
                grid-template-columns: 1fr !important; /* Force 1 column */
                gap: 20px !important;
            }

            /* 3. Ensure cards fill the width */
            .contact-card {
                width: 100% !important;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php';?>

    <section class="section-container compact-container">
        
        <div class="section-header compact-header">
            <div class="section-title">Comms <span>Link</span></div>
            <div style="font-family: 'Share Tech Mono'; color: #666; font-size: 0.9rem;">CHANNEL: <span style="color: var(--droid-green)">OPEN</span></div>
        </div>

        <div style="max-width: 900px; width: 100%; margin: 0 auto;">
            
            <div class="intel-box zoomInUp">
                <div class="intel-header">Establish Connection</div>
                <p class="intel-text">
                    Direct uplink channels are available for inquiries, bug reports, and alliance proposals. Select a frequency below to transmit data.
                </p>
            </div>

            <div class="games-grid" style="grid-template-columns: repeat(3, 1fr); gap: 20px;">
                
                <a href="mailto:admin@droidgames.net" class="tech-card contact-card zoomInUp" style="animation-delay: 0.2s;">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>
                    
                    <div class="card-body">
                        <div class="contact-icon">✉</div>
                        <div class="contact-label">SECURE MAIL</div>
                        <div class="contact-detail">admin@droidgames.net</div>
                    </div>
                </a>

                <a href="https://github.com/deaddroid403" target="_blank" class="tech-card contact-card zoomInUp" style="animation-delay: 0.3s;">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>
                    
                    <div class="card-body">
                        <div class="contact-icon">⌘</div>
                        <div class="contact-label">SOURCE CODE</div>
                        <div class="contact-detail">github.com/droidgames</div>
                    </div>
                </a>

                <a href="#" target="" class="tech-card contact-card zoomInUp" style="animation-delay: 0.4s;">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>
                    
                    <div class="card-body">
                        <div class="contact-icon">⚡</div>
                        <div class="contact-label">THE DEVELOPER</div>
                        <div class="contact-detail">Connect on LinkedIn</div>
                    </div>
                </a>

            </div>

        </div>
    </section>

    <script src="/static/stars.js"></script>
</body>
</html>