<?php
// games/chessgame.php
require '../config.php';

// Security Check
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// --- 1. FETCH USER VICTORIES ---
$userWins = [];
if (isset($pdo)) {
    try {
        // Fetch all win records for this user
        $stmt = $pdo->prepare("SELECT bot_difficulty, wins FROM user_chess_victories WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Map them to an array: ['elo_400' => 5, 'elo_800' => 2]
        foreach ($results as $row) {
            $userWins[$row['bot_difficulty']] = $row['wins'];
        }
    } catch (Exception $e) {
        // If table doesn't exist or DB error, we just show 0
    }
}

// --- BOT & MODE CONFIGURATION ---
$bots = [
    // 1. P2P
    [
        "name" => "LOCAL HOST",
        "elo" => "N/A",
        "slogan" => "Manual Override. Human vs Human.",
        "difficulty" => "p2p",
        "difficulty_name" => "PLAYER VS PLAYER", // NEW FIELD
        "avatar" => "/assets/pvp.png"
    ],
    // 2. LEVEL 1 (400)
    [
        "name" => "RUSTY COG",
        "elo" => 400,
        "slogan" => "My logic circuits are still booting up.",
        "difficulty" => "elo_400",
        "difficulty_name" => "NOVICE", // NEW FIELD
        "avatar" => "/assets/broken_machine.png"
    ],
    // 3. LEVEL 2 (800)
    [
        "name" => "SCRIPT KIDDIE",
        "elo" => 800,
        "slogan" => "I downloaded this strategy from the net.",
        "difficulty" => "elo_800",
        "difficulty_name" => "EASY", // NEW FIELD
        "avatar" => "/assets/anonymous.png"
    ],
    // 4. LEVEL 3 (1200)
    [
        "name" => "LOGIC GATE",
        "elo" => 1200,
        "slogan" => "If (Mistake) { Checkmate(); }",
        "difficulty" => "elo_1200",
        "difficulty_name" => "INTERMEDIATE", // NEW FIELD
        "avatar" => "/assets/villain.png"
    ],
    // 5. LEVEL 4 (1600)
    [
        "name" => "NEON KNIGHT",
        "elo" => 1600,
        "slogan" => "My aggression is calculated.",
        "difficulty" => "elo_1600",
        "difficulty_name" => "ADVANCED", // NEW FIELD
        "avatar" => "/assets/scientific.png"
    ],
    // 6. LEVEL 5 (2000)
    [
        "name" => "DEEP FLUX",
        "elo" => 2000,
        "slogan" => "Analyzing 4 million outcomes...",
        "difficulty" => "elo_2000",
        "difficulty_name" => "EXPERT", // NEW FIELD
        "avatar" => "/assets/cyborg.png"
    ],
    // 7. LEVEL 6 (2500)
    [
        "name" => "THE ARCHITECT",
        "elo" => 2500,
        "slogan" => "Human error is inevitable.",
        "difficulty" => "elo_2500",
        "difficulty_name" => "MASTER", // NEW FIELD
        "avatar" => "/assets/god.png"
    ],
    // 8. LEVEL 7 (3000)
    [
        "name" => "THE CORE",
        "elo" => 3000,
        "slogan" => "Your defeat was written in the code.",
        "difficulty" => "elo_3000",
        "difficulty_name" => "GRANDMASTER", // NEW FIELD
        "avatar" => "/assets/illuminati.png"
    ],
    // 9. RANDOM
    [
        "name" => "UNKNOWN ENTITY",
        "elo" => "????",
        "slogan" => "[ DATA CORRUPTED ]",
        "difficulty" => "random",
        "difficulty_name" => "UNPREDICTABLE", // NEW FIELD
        "avatar" => "/assets/unknown.png"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Select Opponent</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/game.css">
    <link rel="stylesheet" href="/static/stars.css">
    <link rel="stylesheet" href="/static/chess.css">

</head>
<body>
    <?php include '../header.php'; ?>
    <script src="/static/stars.js"></script>

    <div class="section-container">
        <div class="section-header">
            <div class="section-title">NEURAL <span>CHESS</span></div>
            <div style="font-family: 'Share Tech Mono'; color: #666;">BOARD ACCESS: <span style="color: var(--droid-green)">GRANTED</span></div>
        </div>

        <div class="games-grid">
            <?php foreach ($bots as $bot): ?>
                <div class="tech-card">
                    <div class="corner-accent c-tl"></div>
                    <div class="corner-accent c-br"></div>

                    <?php 
                        if ($bot['difficulty'] !== 'p2p'):
                            $diffKey = $bot['difficulty'];
                            $wins = isset($userWins[$diffKey]) ? $userWins[$diffKey] : 0;
                    ?>
                    <div class="bot-elo-badge">ELO: <?php echo $bot['elo']; ?></div>
                    <div class="bot-defeated-badge">DEFEATED: <?php echo $wins; ?></div>
                    <?php endif; ?>

                    <div class="card-visual">
                        <img src="<?php echo $bot['avatar']; ?>" class="game-icon" alt="Bot Avatar">
                    </div>

                    <div class="card-body">
                        <div>
                            <div class="card-tags">AI LEVEL: <?php echo $bot['difficulty_name']; ?></div>
                            <div class="card-title"><?php echo $bot['name']; ?></div>
                            <p style="color: #666; font-size: 0.9rem; font-style: italic;">
                                "<?php echo $bot['slogan']; ?>"
                            </p>
                        </div>
                        
                        <button class="btn-launch" 
                                onclick="openConfigModal('<?php echo $bot['difficulty']; ?>', '<?php echo $bot['name']; ?>')">
                            <?php echo ($bot['difficulty'] === 'p2p') ? 'START SESSION' : 'CHALLENGE ME'; ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="config-modal" class="modal-overlay">
        <div class="config-box">
            <h2 class="config-title">MATCH SETTINGS</h2>
            <p id="selected-bot-name" style="text-align:center; color: #888; font-family: var(--font-code); margin-bottom: 20px;">VS. UNKNOWN</p>

            <form action="chessplay.php" method="GET" id="match-form">
                <input type="hidden" name="difficulty" id="input-difficulty">

                <div class="option-group">
                    <span class="option-label">SELECT SIDE</span>
                    <div class="radio-flex">
                        <label>
                            <input type="radio" name="side" value="white" checked>
                            <span class="radio-btn-visual">WHITE</span>
                        </label>
                        <label>
                            <input type="radio" name="side" value="random">
                            <span class="radio-btn-visual">RANDOM</span>
                        </label>
                        <label>
                            <input type="radio" name="side" value="black">
                            <span class="radio-btn-visual">BLACK</span>
                        </label>
                    </div>
                </div>

                <div class="option-group">
                    <span class="option-label">TIME CONTROL (MINUTES)</span>
                    <div class="radio-flex">
                        <label>
                            <input type="radio" name="timer" value="5">
                            <span class="radio-btn-visual">5 M</span>
                        </label>
                        <label>
                            <input type="radio" name="timer" value="10" checked>
                            <span class="radio-btn-visual">10 M</span>
                        </label>
                        <label>
                            <input type="radio" name="timer" value="30">
                            <span class="radio-btn-visual">30 M</span>
                        </label>
                        <label>
                            <input type="radio" name="timer" value="60">
                            <span class="radio-btn-visual">60 M</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-start">START MATCH</button>
            </form>
        </div>
    </div>

    <script>
        // --- 1. WEB AUDIO API SYSTEM (Zero Latency) ---
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        const audioCtx = new AudioContext();
        let clickBuffer = null;

        // Fetch and Decode the audio into raw memory immediately
        fetch('/assets/click.wav')
            .then(response => response.arrayBuffer())
            .then(arrayBuffer => audioCtx.decodeAudioData(arrayBuffer))
            .then(decodedAudio => {
                clickBuffer = decodedAudio;
                console.log("Audio System: RAM Buffer Loaded");
            })
            .catch(e => console.error("Audio Load Failed:", e));

        function playInstantClick() {
            // Resume context if browser suspended it (common in Chrome)
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }

            if (clickBuffer) {
                const source = audioCtx.createBufferSource();
                source.buffer = clickBuffer;
                source.connect(audioCtx.destination);
                source.start(0); // Plays instantly
            }
        }

        // --- 2. YOUR UI LOGIC ---
        const modal = document.getElementById('config-modal');
        const inputDifficulty = document.getElementById('input-difficulty');
        const botNameDisplay = document.getElementById('selected-bot-name');
        const matchForm = document.getElementById('match-form');
        
        function openConfigModal(difficulty, botName) {
            // Trigger the new instant sound
            playInstantClick();

            inputDifficulty.value = difficulty;
            botNameDisplay.innerText = (difficulty === 'p2p') ? botName : "VS. " + botName;
            
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        function closeModal() {
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        matchForm.addEventListener('submit', (e) => {
            const btn = matchForm.querySelector('.btn-start');
            btn.innerText = "INITIALIZING...";
            btn.style.background = "white";
        });

        // Optional: Add to radio buttons too
        document.querySelectorAll('.radio-flex label').forEach(lbl => {
            lbl.addEventListener('mousedown', () => playInstantClick());
        });
    </script>
</body>
</html>