<?php
// games/mcqplay.php
require '../config.php';

// 1. Security & Validation
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['category']) || !isset($_GET['difficulty'])) {
    header("Location: mcqgame.php");
    exit;
}

// 2. Initialize Game Session
$_SESSION['current_game_category'] = $_GET['category'];
$_SESSION['current_game_difficulty'] = $_GET['difficulty'];

$catDisplay = strtoupper(htmlspecialchars($_GET['category']));
$diffDisplay = strtoupper(htmlspecialchars($_GET['difficulty']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | MCQ Session</title>
    
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/stars.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        /* --- LAYOUT FIXES (Desktop Defaults) --- */
        .hud-panel {
            max-width: 900px;
            margin: 90px auto 40px; 
            padding: 20px;
        }
        
        .hud-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(10, 20, 10, 0.9);
            border: 1px solid var(--droid-green);
            padding: 15px 30px;
            margin-bottom: 30px;
            font-family: 'Share Tech Mono';
            box-shadow: 0 0 10px rgba(57, 255, 20, 0.1);
        }
        .stat-item {
            flex: 1;        /* Makes all 3 items take up exactly 33.3% width */
            width: 0;       /* CSS trick to ensure they don't expand based on content */
            min-width: 0;   /* CRITICAL FIX: Allows flex items to shrink below content size */
        }
        
        .stat-item span { color: #888; font-size: 0.8rem; display: block; letter-spacing: 1px;}
        
        .stat-item strong { 
            color: white; 
            font-size: 1.2rem; 
            color: var(--droid-green);
            /* CRITICAL FIX: Ensure long text doesn't break layout even on desktop */
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; 
        }

        .question-card {
            background: rgba(5, 5, 5, 0.95);
            border: 1px solid #333;
            padding: 40px;
            min-height: 200px;
            position: relative;
            margin-bottom: 25px;
        }
        
        .question-text {
            font-family: 'Orbitron';
            color: white;
            font-size: 1.3rem;
            line-height: 1.6;
        }

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            overflow: hidden; 
        }

        /* --- BUTTON STYLES --- */
        .option-btn {
            background: linear-gradient(90deg, #111 0%, #050505 100%);
            border: 1px solid #333;
            padding: 20px;
            color: #ccc;
            font-family: 'Rajdhani';
            font-size: 1.1rem;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s; 
            position: relative;
            display: flex;
            align-items: center;
            --animate-duration: 0.8s;
        }
        
        .opt-key {
            color: var(--droid-green); 
            font-weight: bold; 
            margin-right: 15px;
            min-width: 30px; 
        }

        .option-btn:hover {
            border-color: var(--droid-green);
            color: white;
            background: rgba(57, 255, 20, 0.05);
        }

        /* --- LOGIC STATES --- */
        .option-btn.correct { 
            background: var(--droid-green) !important; 
            color: #000000 !important; 
            border-color: var(--droid-green); 
            box-shadow: 0 0 5px var(--droid-green); 
            font-weight: bold;
        }
        
        .option-btn.correct * { color: #000000 !important; }

        .option-btn.wrong { 
            background: rgba(255, 0, 85, 0.2) !important; 
            color: white !important; 
            border-color: var(--neon-pink); 
            opacity: 0.8;
        }
        
        .disabled { pointer-events: none; }

        /* --- NEXT BUTTON --- */
        #btn-next-container {
            text-align: right;
            margin-top: 20px;
            height: 50px; 
        }
        .btn-next {
            display: none; 
            background: transparent;
            border: 1px solid var(--droid-green);
            color: var(--droid-green);
            padding: 10px 40px;
            font-family: 'Orbitron';
            font-size: 1.2rem;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s;
        }
        .btn-next:hover {
            background: var(--droid-green);
            color: black;
            box-shadow: 0 0 15px var(--droid-green);
        }

        /* Loader */
        #loading-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            z-index: 100;
        }
        
        /* Mute Button */
        #audio-toggle {
            position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px;
            background: rgba(10, 20, 10, 0.9); border: 1px solid var(--droid-green);
            border-radius: 50%; display: flex; justify-content: center; align-items: center;
            font-size: 1.5rem; cursor: pointer; z-index: 1000; transition: all 0.3s ease;
            box-shadow: 0 0 8px rgba(57, 255, 20, 0.2); user-select: none;
        }
        #audio-toggle:hover { transform: scale(1.1); box-shadow: 0 0 20px var(--droid-green); color: black; }
        #audio-toggle.muted { border-color: #666; color: #666; box-shadow: none; }
        #audio-toggle.muted:hover { background: #333; color: white; }

        /* --- MOBILE GAMEPLAY OVERRIDES (Merged) --- */
        @media (max-width: 768px) {
            
            /* 1. Fix the Top HUD (Stack it!) */
            .hud-panel {
                margin-top: 80px; 
                padding: 10px;
            }

            .hud-stats {
                flex-direction: row; 
                padding: 10px;
                gap: 5px;
            }

            /* 2. Fix Text Sizing and Truncation */
            .stat-item {
                min-width: 0; /* Important for flex child to shrink */
            }

            .stat-item strong {
                font-size: 0.85rem !important; 
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis; /* Adds "..." */
            }

            .stat-item span {
                font-size: 0.6rem !important; 
            }

            /* 3. Stack the Answer Options */
            .options-grid {
                grid-template-columns: 1fr; 
                gap: 12px;
            }

            /* 4. Make Buttons More Tappable */
            .option-btn {
                padding: 15px;
                font-size: 1rem;
            }

            /* 5. Adjust Question Text Size */
            .question-card {
                padding: 25px;
                min-height: auto; 
            }
            
            .question-text {
                font-size: 1.1rem; 
            }

            /* 6. Fix Next Button Alignment */
            #btn-next-container {
                text-align: center; 
            }
            
            .btn-next {
                width: 100%; 
                padding: 15px 0;
            }

            /* 7. Prevent Header Flickering */
            .profile-badge {
                flex-shrink: 0; 
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="hud-panel">
        
        <div class="hud-stats">
            <div class="stat-item" style="text-align: left;">
                <span>PROTOCOL / THREAT</span>
                <strong style="font-size: 1rem;"><?php echo $catDisplay; ?> // <?php echo $diffDisplay; ?></strong>
            </div>
            <div class="stat-item" style="text-align: center;">
                <span>QUESTION</span>
                <strong id="q-counter" style="color: white;">WAITING...</strong>
            </div>
            <div class="stat-item" style="text-align: right;">
                <span>INTEL SOLVED</span>
                <strong id="score-display">0</strong>
            </div>
        </div>

        <div style="position: relative; min-height: 400px;">
            
            <div id="loading-overlay">
                <div class="status-dot" style="width: 20px; height: 20px; margin-bottom: 20px;"></div>
                <h2 style="font-family: 'Orbitron'; color: white;" id="loading-text">ESTABLISHING UPLINK...</h2>
                <p style="font-family: 'Share Tech Mono'; color: var(--droid-green);">FETCHING MCQ NEURAL DATA</p>
            </div>

            <div id="game-interface" style="display: none;">
                <div class="question-card">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>
                    <div class="question-text" id="question-text"></div>
                </div>

                <div class="options-grid" id="options-container">
                    </div>

                <div id="btn-next-container">
                    <button id="btn-next" class="btn-next">NEXT QUESTION >></button>
                </div>
            </div>

        </div>
    </div>

    <script>
        const GAME_CONFIG = {
            category: "<?php echo $_SESSION['current_game_category']; ?>",
            difficulty: "<?php echo $_SESSION['current_game_difficulty']; ?>",
            handlerUrl: "/games/mcq_handler.php"
        };
    </script>
    <script src="/static/stars.js"></script>
    <script src="/static/mcq_engine.js"></script>
    <script src="/static/mcq_audio.js"></script>
</body>
</html>