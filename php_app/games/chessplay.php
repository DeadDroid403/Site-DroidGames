<?php
// games/chessplay.php
require '../config.php';

// 1. Security & Validation
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['difficulty'])) {
    header("Location: chessgame.php");
    exit;
}

// 2. Configuration & Bot Lookup
$difficultyID = $_GET['difficulty'];
$playerSide = $_GET['side'] ?? 'white';
$timer = $_GET['timer'] ?? 10;

// Re-define bots array for lookup (or include from a shared file if you have one)
$bots = [
    "p2p" => [
        "name" => "LOCAL HOST",
        "elo" => "N/A",
        "avatar" => "/assets/pvp.png"
    ],
    "elo_400" => [
        "name" => "RUSTY COG",
        "elo" => "400",
        "avatar" => "/assets/broken_machine.png"
    ],
    "elo_800" => [
        "name" => "SCRIPT KIDDIE",
        "elo" => "800",
        "avatar" => "/assets/anonymous.png"
    ],
    "elo_1200" => [
        "name" => "LOGIC GATE",
        "elo" => "1200",
        "avatar" => "/assets/villain.png"
    ],
    "elo_1600" => [
        "name" => "NEON KNIGHT",
        "elo" => "1600",
        "avatar" => "/assets/scientific.png"
    ],
    "elo_2000" => [
        "name" => "DEEP FLUX",
        "elo" => "2000",
        "avatar" => "/assets/cyborg.png"
    ],
    "elo_2500" => [
        "name" => "THE ARCHITECT",
        "elo" => "2500",
        "avatar" => "/assets/god.png"
    ],
    "elo_3000" => [
        "name" => "THE CORE",
        "elo" => "3000",
        "avatar" => "/assets/illuminati.png"
    ],
    "random" => [
        "name" => "UNKNOWN ENTITY",
        "elo" => "????",
        "avatar" => "/assets/unknown.png"
    ]
];


$currentBot = $bots[$difficultyID] ?? $bots['random'];

// Handle Random Side
if ($playerSide === 'random') {
    $playerSide = (rand(0, 1) === 0) ? 'white' : 'black';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Neural Chess</title>
    
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/stars.css">
    <link rel="stylesheet" href="/static/chess.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="hud-panel">
        <div class="hud-stats">
            <div class="stat-item" style="text-align: left; align-items: flex-start;">
                <strong id="status-display" style="color: #aaa; font-size: 1.1rem;">CONNECTING...</strong>
            </div>
            
            <div class="stat-item" style="text-align: center; align-items: center;">
                <strong id="turn-indicator" style="color: white; font-size: 1.4rem;">INITIALIZING...</strong>
            </div>
            
            <div class="stat-item" style="flex-direction: row; justify-content: flex-end; align-items: center;">
                <div class="opponent-info">
                    <div class="opponent-name"><?php echo $currentBot['name']; ?></div>
                    <div class="opponent-elo">RATING: <?php echo $currentBot['elo']; ?></div>
                </div>
                <img src="<?php echo $currentBot['avatar']; ?>" class="hud-avatar">
            </div>
        </div>

        <div class="board-container">
            <div class="board-wrapper">
                <div id="timer-opponent" class="chess-timer">00:00</div>

                <div id="board" class="<?php echo ($playerSide === 'black') ? 'flipped' : ''; ?> <?php echo ($difficultyID === 'p2p') ? 'p2p-mode' : ''; ?>"></div>

                <div id="timer-player" class="chess-timer">00:00</div>
            </div>
        </div>

    </div>
    <div id="promotion-modal" class="promo-modal">
        <div class="promo-box">
            <div class="promo-title">SELECT UPGRADE</div>
            <div class="promo-options" id="promo-options-container">
                </div>
        </div>
    </div>

    <script>
        const GAME_CONFIG = {
            difficulty: "<?php echo $difficultyID; ?>",
            playerSide: "<?php echo $playerSide; ?>",
            initialTime: <?php echo $timer; ?>, // Minutes
            stockfishPath: "/static/lib/stockfish.js",
            assetsPath: "/assets/chess_pieces/",
            saveUrl: "/games/save_victory.php" 
        };
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/chess.js/0.10.3/chess.min.js"></script>
    <script src="/static/stars.js"></script>
    <script src="/static/chess_audio.js"></script>
    <script src="/static/chess_engine.js?v=<?php echo time(); ?>"></script>
</body>
</html>