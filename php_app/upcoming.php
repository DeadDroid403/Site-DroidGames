<?php
require 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Upcoming Games</title>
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
            <div class="section-title">UPCOMING <span>Games</span></div>
            <div style="font-family: 'Share Tech Mono'; color: #666;">NEW CHALLENGES: <span style="color: var(--droid-green)">LOADING</span></div>
        </div>
        
        <div class="games-grid">
            
            <!-- Card 1 -->
            <div class="tech-card">
                <div class="corner-accent c-tl"></div>
                <div class="corner-accent c-br"></div>
                
                <div class="card-visual">
                    <img src="assets/vote.png" class="game-icon" alt="MCQ Game Icon">
                </div>

                <div class="card-body">
                    <div>
                        <div class="card-tags">QUIZ // TRIVIA</div>
                        <div class="card-title">MULTIPLE CHOICE ( Multiplayer Mode )</div>
                        <p style="color: #666; font-size: 0.9rem;">Every choice is compared.</p>
                    </div>
                    
                    <button class="btn-launch" >Coming Soon</button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="tech-card">
                <div class="corner-accent c-tl"></div>
                <div class="corner-accent c-br"></div>
                
                <div class="card-visual">
                    <img src="assets/decision.png" class="game-icon" alt="MCQ Game Icon">
                </div>

                <div class="card-body">
                    <div>
                        <div class="card-tags">QUIZ // TRIVIA</div>
                        <div class="card-title">TRUE / FALSE</div>
                        <p style="color: #666; font-size: 0.9rem;">Binary decision enforced.</p>
                    </div>
                    
                    <button class="btn-launch" >Coming Soon</button>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="tech-card">
                <div class="corner-accent c-tl"></div>
                <div class="corner-accent c-br"></div>
                
                <div class="card-visual">
                    <img src="assets/memory.png" class="game-icon" alt="MCQ Game Icon">
                </div>

                <div class="card-body">
                    <div>
                        <div class="card-tags">WORD GAME // MEMORY</div>
                        <div class="card-title">LAST LETTER ( Multiplayer Mode )</div>
                        <p style="color: #666; font-size: 0.9rem;">Think ahead or get trapped.</p>
                    </div>
                    
                    <button class="btn-launch" >Coming Soon</button>
                </div>
            </div>
        </div>
    </section>
    <script src="/static/stars.js"></script>
</body>
</html>