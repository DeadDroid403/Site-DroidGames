<?php
require 'config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Query DB for user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Login Success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    } else {
        $error = "ACCESS DENIED: INVALID CREDENTIALS.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | System Login</title>
    <link rel="stylesheet" href="/static/style.css">
    <link rel="stylesheet" href="/static/auth.css">
    <link rel="stylesheet" href="/static/stars.css">
</head>
<body>

    <header>
        <div class="logo">
            <div class="status-dot"></div>
            DROID<span>GAMES</span>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="/index.php" style="font-size:1.5em;">⮐</a></li>
            </ul>
        </nav>
    </header>

    <div class="auth-wrapper">
        <div class="auth-box">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="font-family: 'Orbitron'; color: white;">SYSTEM <span style="color: var(--droid-green);">LOGIN</span></h2>
                <p style="font-family: 'Share Tech Mono'; color: #666;">// ENTER CREDENTIALS</p>
            </div>

            <?php if ($error): ?>
                <div class="error-msg" style="margin-bottom: 20px; text-align:center; animation: text-flicker 2s infinite;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label class="form-label">USERNAME</label>
                    <input type="text" name="username" class="form-input" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label class="form-label">PASSCODE</label>
                    <input type="password" name="password" class="form-input" required>
                </div>

                <button type="submit" class="primary-btn" style="width: 100%; margin-top: 10px;">
                    INITIATE SESSION
                </button>
            </form>

            <div class="auth-footer">
                First Time Here?  <a href="/register.php">CREATE IDENTITY</a>
            </div>
        </div>
    </div>
    <script src="/static/stars.js"></script>
</body>
</html>