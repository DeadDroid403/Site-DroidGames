<?php
require 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Active Games</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/game.css">
    <link rel="stylesheet" href="/static/stars.css">
</head>
<body>
    <!-- HEADER -->
    <?php include 'header.php';?>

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
                    <img src="assets/mcq_game.png" class="game-icon" alt="MCQ Game Icon">
                </div>

                <div class="card-body">
                    <div>
                        <div class="card-tags">QUIZ // TRIVIA</div>
                        <div class="card-title">MULTIPLE CHOICE</div>
                        <p style="color: #666; font-size: 0.9rem;">Four doors. Only one opens.</p>
                    </div>
                    
                    <button class="btn-launch" data-url="games/mcqgame.php">LAUNCH</button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="tech-card">
                <div class="corner-accent c-tl"></div>
                <div class="corner-accent c-br"></div>
                
                <div class="card-visual">
                    <img src="assets/chess_logo.png" class="game-icon" alt="Chess Game Icon">
                </div>

                <div class="card-body">
                    <div>
                        <div class="card-tags">BOARD GAME // STRATEGY</div>
                        <div class="card-title">CHESS</div>
                        <p style="color: #666; font-size: 0.9rem;">Decisions Decide Destiny</p>
                    </div>
                    
                    <button class="btn-launch" data-url="games/chessgame.php">LAUNCH</button>
                </div>
            </div>
        </div>
    </section>
    <script src="/static/loading_button.js"></script>
    <script src="/static/stars.js"></script>
</body>
</html>