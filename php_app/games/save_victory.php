<?php
// games/save_victory.php
require '../config.php';
header('Content-Type: application/json');

if (empty($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit(json_encode(['status' => 'error']));
}

$input = json_decode(file_get_contents('php://input'), true);
$difficulty = $input['difficulty'] ?? '';
$userId = $_SESSION['user_id'];

// Don't save "Player vs Player" games (playing against yourself)
if ($difficulty === 'p2p') {
    exit(json_encode(['status' => 'ignored']));
}

try {
    // Simple Upsert: If record exists, add 1 to wins. If not, create it.
    $sql = "INSERT INTO user_chess_victories (user_id, bot_difficulty, wins, last_won_at) 
            VALUES (?, ?, 1, NOW()) 
            ON DUPLICATE KEY UPDATE wins = wins + 1, last_won_at = NOW()";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $difficulty]);

    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error']);
}
?>