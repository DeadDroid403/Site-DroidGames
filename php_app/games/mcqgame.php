<?php
// games/mcqgame.php
require '../config.php';

// Force login
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// --- NEW: FETCH SCORE LOGIC ---
$userId = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Calculate Total Score (Count of solved questions)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM user_solved_questions WHERE user_id = ?");
$stmt->execute([$userId]);
$totalScore = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | MCQ Config</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/auth.css">
    <link rel="stylesheet" href="/static/stars.css">
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="auth-wrapper" style="padding-top: 100px;">
        <div class="auth-box" style="max-width: 600px;">
            
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-family: 'Orbitron'; color: white; text-transform: uppercase;">
                    WELCOME BACK <span style="color: var(--droid-green);"><?php echo htmlspecialchars($username); ?></span>
                </h2>
                
                <div style="margin-top: 10px; padding: 10px; background: rgba(0,0,0,0.3); border: 1px dashed #333; display: inline-block; min-width: 200px;">
                    <?php if ($totalScore > 0): ?>
                        <p style="font-family: 'Share Tech Mono'; color: #888; font-size: 0.9rem; margin-bottom: 5px;">TOTAL SCORE</p>
                        <div style="font-family: 'Teko'; font-size: 2rem; color: var(--droid-green); line-height: 1; text-shadow: 0 0 10px rgba(57,255,20,0.4);">
                            <?php echo number_format($totalScore); ?>
                        </div>
                    <?php else: ?>
                        <p style="font-family: 'Share Tech Mono'; color: #666; font-size: 0.9rem;">NO SCORE YET</p>
                    <?php endif; ?>
                </div>

                <p style="font-family: 'Share Tech Mono'; color: #666; margin-top: 20px;">// CONFIGURE NEXT MCQ MISSION</p>
            </div>

            <form action="mcqplay.php" method="GET">
                
                <div class="form-group">
                    <label class="form-label">TARGET DATASET (CATEGORY)</label>
                    <select name="category" class="form-input" style="cursor: pointer;" required>
                        <option value="general knowledge">General Knowledge</option>
                        <option value="cyber security">Cyber Security</option>
                        <option value="web app security">Web App Security</option>
                        <option value="network security">Network Security</option>
                        <option value="cryptography">Cryptography</option>
                        <option value="digital forensics">Digital Forensics</option>
                        <option value="binary exploitation">Binary Exploitation</option>
                        <option value="reverse engineering">Reverse Engineering</option>
                        <option value="linux">Linux</option>
                        <option value="networking">Networking</option>
                        <option value="programming">General Programming</option>
                        <option value="python programming">Python Programming</option>
                        <option value="c or c++ programming">C/C++ Programming</option>
                        <option value="javascript programming">Javascript Programming</option>
                        <option value="java programming">Java Programming</option>
                        <option value="php programming">PHP Programming</option>
                        <option value="cloud computing">Cloud Computing</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">THREAT LEVEL (DIFFICULTY)</label>
                    <select name="difficulty" class="form-input" style="cursor: pointer;" required>
                         <option value="very easy">Very Easy (Civilian)</option>
                         <option value="easy">Easy (Recruit)</option>
                         <option value="medium">Medium (Operative)</option>
                         <option value="hard">Hard (Veteran)</option>
                         <option value="extremely hard">Extremely Hard (Cyber God)</option>
                    </select>
                </div>

                <button type="submit" class="primary-btn" style="width: 100%; margin-top: 20px;">
                    INITIATE MISSION
                </button>
                
                <div style="text-align: center; margin-top: 15px;">
                    <a href="/games.php" style="color: #666; font-size: 0.9rem;">ABORT LINK</a>
                </div>
            </form>
        </div>
    </div>
    <script src="/static/stars.js"></script>
</body>
</html>