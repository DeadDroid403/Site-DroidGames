<?php
require 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>DroidGames | Home</title>
    <link rel="stylesheet" href="/static/style.css">
    <style>
        /* The container that holds the particles */
        .center {
            position: absolute; 
            
            /* FIX 1: Account for the 80px header padding. 
               Mathematical center + half of header height (40px) aligns it with text. */
            top: calc(50% + 40px);
            left: 50%;
            
            transform: translate(-50%, -50%); 
            width: 200px;
            height: 200px;
            z-index: 1; 
            pointer-events: none; 
        }

        /* The individual particles */
        .thing {
            position: absolute;
            
            /* FIX 2: Force particles to start from the MIDDLE of the box, not top-left */
            top: 50%;
            left: 50%;
            margin-top: -2.5px;  
            margin-left: -2.5px; 
            
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor; 
            animation: thingy 3s ease-in infinite alternate;
        }

        /* The base animation for the particles */
        @keyframes thingy {
            to { transform: translate3d(0, 0, 0); } 
        }

        /* Ensure HUD rings stay behind content */
        .hud-ring {
            z-index: 1; 
        }

        /* Ensure Text/Buttons are ABOVE the animation */
        .hero-content {
            z-index: 10; 
            position: relative; 
        }
    </style>
</head>
<body>
    <?php include 'header.php';?>

    <section class="hero">
        <div class="hud-ring r1"></div>
        <div class="hud-ring r2"></div>

        <div class="center"></div>

        <div class="hero-content">
            <div class="subtitle">/// Your Mind vs. an Evolving Intelligence</div>
            <div class="glitch-wrapper">
                One More Question<br>
                <span style="color: var(--droid-green);">One More Level</span>
            </div>
            <p style="color: #aaa; margin-bottom: 40px; font-size: 1.5rem; max-width: 900px; margin-left: auto; margin-right: auto;">
                Where AI-powered puzzles challenge your logic, test your instincts, and adapt to how you think.
            </p>
            <button class="primary-btn" onclick="window.location.href='/games.php'">
                Play Now!
            </button>
        </div>
    </section>

    <script>
        // 1. Create a dedicated style tag for the animation so we don't break existing CSS
        const animationStyle = document.createElement("style");
        document.head.appendChild(animationStyle);

        const n = 360; // Number of particles
        let css = "";

        // 2. Generate the Keyframes and specialized CSS for each particle
        for (let i = 1; i <= n; i++) {
            css += `
            .thing:nth-child(${i}) {
                animation-name: stuff-${i};
                animation-delay: ${i * 0.005}s;
                color: hsl(${-i}, 100%, 50%);
                transform:
                    rotateZ(${i * 45}deg)
                    perspective(40px)
                    translate3d(${i}px, ${i}px, ${i * -0.075}px);
            }

            @keyframes stuff-${i} {
                100% {
                    color: hsl(${i}, 100%, 70%);
                    transform:
                        rotateZ(${i * 90}deg)
                        rotateX(${i}deg)
                        perspective(15px)
                        translate3d(${-i * 3}px, ${i * 2}px, ${i * -0.075}px);
                }
            }
            `;
        }

        animationStyle.innerHTML = css;

        // 3. Create the DIVs
        const center = document.querySelector(".center");
        for (let i = 0; i < n; i++) {
            const d = document.createElement("div");
            d.className = "thing";
            center.appendChild(d);
        }
    </script>
</body>
</html>