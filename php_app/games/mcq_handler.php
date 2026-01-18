<?php
// games/mcq_handler.php
ini_set('display_errors', 0);
error_reporting(E_ALL);
set_time_limit(120); 

require '../config.php'; 

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

switch ($action) {
    case 'fetch_questions':
        handleFetch($pdo, $userId, $input);
        break;

    case 'mark_solved':
        handleMarkSolved($pdo, $userId, $input);
        break;

    case 'prefetch':
        handlePrefetch($pdo, $userId, $input);
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}

// ==========================================
// 1. FETCH LOGIC
// ==========================================
function handleFetch($pdo, $userId, $input) {
    $topic = $input['category'] ?? 'programming';
    $difficulty = $input['difficulty'] ?? 'Medium';
    $limit = 15;
    $errors = null;
    
    // NEW: Client sends IDs it already has currently loaded. Exclude them!
    $excludeIds = $input['exclude_ids'] ?? [];

    $questions = getUnsolvedQuestions($pdo, $userId, $topic, $difficulty, $limit, $excludeIds);

    if (count($questions) < $limit) {
        stockpileQuestions($pdo, $topic, $difficulty,$errors);
        $questions = getUnsolvedQuestions($pdo, $userId, $topic, $difficulty, $limit, $excludeIds);
    }

    if (empty($questions)) {
        if ($errors) {
        echo json_encode(['status' => 'error', 'message' => "$errors"]);
        return;
        } else {
        echo json_encode(['status' => 'error', 'message' => 'No new questions available.']);
        return;
        }
    }

    echo json_encode([
        'status' => 'success',
        'questions' => $questions,
        'count' => count($questions)
    ]);
}

// ==========================================
// 2. MARK SOLVED (Now supports single or batch)
// ==========================================
function handleMarkSolved($pdo, $userId, $input) {
    $questionIds = $input['question_ids'] ?? [];
    
    if (!empty($questionIds)) {
        $placeholders = [];
        $params = [];
        foreach ($questionIds as $qid) {
            $placeholders[] = "(?, ?)";
            $params[] = $userId;
            $params[] = $qid;
        }

        if (!empty($placeholders)) {
            $sql = "INSERT IGNORE INTO user_solved_questions (user_id, question_id) VALUES " . implode(', ', $placeholders);
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
    }
    echo json_encode(['status' => 'success']);
}

// ==========================================
// 3. PREFETCH
// ==========================================
function handlePrefetch($pdo, $userId, $input) {
    $topic = $input['category'] ?? 'programming';
    $difficulty = $input['difficulty'] ?? 'Medium';
    
    $count = countAvailableQuestions($pdo, $userId, $topic, $difficulty);

    if ($count < 60) {
        $added = stockpileQuestions($pdo, $topic, $difficulty);
        echo json_encode(['status' => 'success', 'added' => $added]);
    } else {
        echo json_encode(['status' => 'skipped']);
    }
}

// ==========================================
// HELPERS
// ==========================================
function getUnsolvedQuestions($pdo, $userId, $topic, $difficulty, $limit, $excludeIds = []) {
    $sql = "SELECT q.* FROM questions q
            LEFT JOIN user_solved_questions usq ON q.id = usq.question_id AND usq.user_id = ?
            WHERE q.topic = ? 
              AND q.difficulty = ? 
              AND usq.question_id IS NULL";
    
    // NEW: Exclude IDs currently in client's queue
    if (!empty($excludeIds)) {
        // Sanitize integers
        $cleanIds = array_map('intval', $excludeIds);
        $sql .= " AND q.id NOT IN (" . implode(',', $cleanIds) . ")";
    }

    $sql .= " ORDER BY RAND() LIMIT ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $userId, PDO::PARAM_INT);
    $stmt->bindValue(2, $topic, PDO::PARAM_STR);
    $stmt->bindValue(3, $difficulty, PDO::PARAM_STR);
    $stmt->bindValue(4, $limit, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function countAvailableQuestions($pdo, $userId, $topic, $difficulty) {
    $sql = "SELECT COUNT(*) FROM questions q
            LEFT JOIN user_solved_questions usq ON q.id = usq.question_id AND usq.user_id = ?
            WHERE q.topic = ? AND q.difficulty = ? AND usq.question_id IS NULL";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $topic, $difficulty]);
    return $stmt->fetchColumn();
}

function stockpileQuestions($pdo, $topic, $difficulty, &$errors = null) {
    $aiQuestions = fetchFromAI($topic, $difficulty, $errors);
    
    if ($aiQuestions) {
        $insertSql = "INSERT IGNORE INTO questions (topic, difficulty, question, a, b, c, d, answer, content_hash) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $insertStmt = $pdo->prepare($insertSql);
        
        $addedCount = 0;
        foreach ($aiQuestions as $q) {
            // VALIDATION: Skip if question or answer is empty
            if (empty($q['question']) || empty($q['answer'])) continue;

            $hash = md5(trim($q['question']) . $topic . $difficulty);
            
            // Normalize Answer (Ensure it's just 'a', 'b', etc)
            $cleanAnswer = strtolower(substr(trim($q['answer']), 0, 1));

            try {
                $insertStmt->execute([
                    $topic, $difficulty, $q['question'], 
                    $q['a'], $q['b'], $q['c'], $q['d'], 
                    $cleanAnswer, $hash
                ]);
                if ($insertStmt->rowCount() > 0) $addedCount++;
            } catch (Exception $e) { }
        }
        return $addedCount;
    }
    return 0;
}

// ==========================================
// AI LOGIC (Unchanged)
// ==========================================
function fetchFromAI($topic, $difficulty, &$errors = null) {
    // Use your specific key or environment variable
    $apiKeys = [getenv('API_TOKEN'),getenv('API_TOKEN2')];
    
    $prompt = <<<EOD
SYSTEM:
You are a JSON‑only generator of high‑quality, scenario‑driven $topic MCQs. You must obey these rules exactly:
1. Respond **only** with a single JSON array of objects—no markdown, code fences, commentary, or extra text. this is extremely important step and you must have to follow this. do not output anything else other than the JSON data array.
2. Return **exactly** 15 objects—no more, no fewer.
3. **most important rule** Each object must have **exactly** these keys in this order:
   • "question" (string)  
   • "a"        (string)  
   • "b"        (string)  
   • "c"        (string)  
   • "d"        (string)  
   • "answer"   (one of "a","b","c","d")  
4. Do **not** include any other keys or nested structures.
5. The text of "question" must not contain any of the words used in its own answer options.
6. Questions must be **unique**, **non‑cliché**, and **realistic**—draw on actual enterprise, real-world scenarios, textbook definitions, abbreviations, etc.
7. Distractors (“a”–“d” wrong choices) must be **plausible** for the scenario; avoid obviously irrelevant options.
8. You **must** obey this rule - Do not repeat the questions. Do not **repeat** the same question type or topic—vary across sub fields of $topic. questions **must** be fully random and unique each time.
9. Questions **must** be in this form - 5 full‑form abbreviation questions and 5 pure definition‑recall key‑term questions (no scenarios, which and what style questions) and 5 analysis‑level scenario‑driven reasoning questions.
10. in 5 scenario-driven questions, Focus on **analysis‑level** or **scenario‑driven style** reasoning questions (e.g. log/code/config analysis, multi‑step puzzles, scenario mitigations, identify a subtle flaw, fixing a code or issue, etc).
11. in 5 full-forms and abbreviations questions, Focus on asking for full forms and abbreviations by giving the short form in question and asking for its full form.
12. in 5 text definition questions, Focus on pure definition‑recall, key‑term, which and what style questions (no scenarios).
13. generate questions according to this difficulty $difficulty. the difficulty of the questions must be $difficulty.
  

USER:
Generate exactly 15 multiple‑choice questions.
Set the topic to $topic.
Set the difficulty to $difficulty.   
Output must be exactly one JSON array of 15 objects conforming to the schema above—no extra text.
EOD;
    
    foreach ($apiKeys as $index => $apiKey) {
        try {
            $ch = curl_init('https://openrouter.ai/api/v1/completions');
            
            $body = [
                'model' => 'google/gemma-3-27b-it:free',
                'prompt' => $prompt,
                'temperature' => 0.7,
                'max_tokens'  => 3000,
            ];

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $apiKey,
                    'HTTP-Referer: https://droidgames.site',
                    'X-Title: DroidGames'
                ],
                CURLOPT_POSTFIELDS => json_encode($body),
                CURLOPT_TIMEOUT => 60,
            ]);

            $response = curl_exec($ch);
            
            if (curl_errno($ch)) throw new Exception(curl_error($ch));
            curl_close($ch);

            $data = json_decode($response, true);

            // 3. CHECK FOR RATE LIMIT ERROR (429)
            if (isset($data['error'])) {
                $errorCode = $data['error']['code'] ?? 0;
                
                // If Rate Limit Exceeded, print msg and Continue to next key
                if ($errorCode == 429) {
                    if ($index == 1) {
                        $errors = "Unable to fetch, LIMIT REACHED !!!";
                    }
                    continue;
                }

                // If other error, throw exception to catch block
                throw new Exception("API Error: " . ($data['error']['message'] ?? 'Unknown'));
            }

            // 4. Parse Success Response
            $text = $data['choices'][0]['text'] ?? null;

            if ($text) {
                $start = strpos($text, '[');
                $end = strrpos($text, ']');
                if ($start !== false && $end !== false) {
                    $jsonStr = substr($text, $start, $end - $start + 1);
                    $questions = json_decode($jsonStr, true);
                    
                    if (is_array($questions)) {
                        return $questions; // SUCCESS: Return data and exit function
                    }
                }
            }

        } catch (Exception $e) {
            sleep(1);
        }
    }
    return null;
}
?>