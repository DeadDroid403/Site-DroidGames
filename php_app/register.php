<?php
require 'config.php';

$errors = [];
$username = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (strlen($password) < 5) {
        $errors['password'] = "PASSWORD INTEGRITY LOW: Must be 5+ chars.";
    }
    if ($password !== $confirm_password) {
        $errors['confirm'] = "PASSCODE MISMATCH.";
    }

    // Check if user exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $errors['db'] = "USER IDENTITY ALREADY REGISTERED IN MAINFRAME.";
        } else {
            // Insert User
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;
                header("Location: index.php"); // Redirect to home on success
                exit;
            } else {
                $errors['db'] = "SYSTEM ERROR: WRITE FAILED.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidGames | Access Request</title>
    <link rel="stylesheet" href="/static/style.css">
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
                <h2 style="font-family: 'Orbitron'; color: white;">INITIALIZE <span style="color: var(--droid-green);">USER</span></h2>
                <p style="font-family: 'Share Tech Mono'; color: #666;">// CREATE NEW IDENTITY</p>
            </div>

            <?php if (isset($errors['db'])): ?>
                <div class="error-msg" style="margin-bottom: 20px; text-align:center;"><?php echo $errors['db']; ?></div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <div class="form-group">
                    <label class="form-label">USERNAME</label>
                    <input type="text" name="username" class="form-input" value="<?php echo htmlspecialchars($username); ?>" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label class="form-label">EMAIL FREQUENCY</label>
                    <input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">PASSCODE</label>
                    <input type="password" name="password" class="form-input" required>
                    <?php if (isset($errors['password'])): ?>
                        <div class="error-msg"><?php echo $errors['password']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">CONFIRM PASSCODE</label>
                    <input type="password" name="confirm_password" class="form-input" required>
                    <?php if (isset($errors['confirm'])): ?>
                        <div class="error-msg"><?php echo $errors['confirm']; ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="primary-btn" style="width: 100%; margin-top: 10px;">
                    REGISTER IDENTITY
                </button>
            </form>

            <div class="auth-footer">
                ALREADY IN THE SYSTEM? <a href="login.php">LOGIN HERE</a>
            </div>
        </div>
    </div>

</body>
</html>