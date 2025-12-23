<?php
require 'config.php';

$errors = [];
$step = 1; // Default to step 1 (Registration Form)

// persistent variables
$username = '';
$email = '';
$hashed_password_carry = '';
$generated_otp = '';

// ==========================================
// LOGIC HANDLER
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- CASE 1: FINALIZING REGISTRATION (OTP SUBMITTED) ---
    if (isset($_POST['verify_otp'])) {
        $step = 2; // Stay on step 2 visual if error occurs
        
        // Retrieve hidden data
        $username = $_POST['h_username'];
        $email = $_POST['h_email'];
        $hashed_password_carry = $_POST['h_password'];
        $generated_otp = $_POST['h_otp'];
        $user_otp = trim($_POST['otp_input']);

        if ($user_otp === $generated_otp) {
            // OTP MATCH! INSERT INTO DB
            $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$username, $email, $hashed_password_carry])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;
                header("Location: index.php"); 
                exit;
            } else {
                $errors['otp'] = "SYSTEM CRITICAL: WRITE FAILED.";
            }
        } else {
            $errors['otp'] = "INVALID OTP. IDENTITY REJECTED.";
        }
    } 
    
    // --- CASE 2: INITIAL REQUEST (VALIDATE & GENERATE OTP) ---
    elseif (isset($_POST['init_register'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // 1. Validation
        if (strlen($password) < 4) {
            $errors['password'] = "PASSWORD INTEGRITY LOW: Must be 4+ chars.";
        }
        if ($password !== $confirm_password) {
            $errors['confirm'] = "PASSCODE MISMATCH.";
        }

        // 2. Check DB if no errors yet
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->rowCount() > 0) {
                $errors['db'] = "USER IDENTITY ALREADY REGISTERED IN MAINFRAME.";
            } else {
                // 3. SUCCESS: Prepare for OTP Step
                $step = 2;
                $generated_otp = rand(100000, 999999); // Generate 6 digit code
                
                // Hash password NOW so we don't pass raw password in hidden fields (Security)
                $hashed_password_carry = password_hash($password, PASSWORD_DEFAULT);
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

            <?php if ($step == 1): ?>
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="font-family: 'Orbitron'; color: white;">INITIALIZE <span style="color: var(--droid-green);">USER</span></h2>
                    <p style="font-family: 'Share Tech Mono'; color: #666;">// CREATE NEW IDENTITY</p>
                </div>

                <?php if (isset($errors['db'])): ?>
                    <div class="error-msg" style="margin-bottom: 20px; text-align:center;"><?php echo $errors['db']; ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <input type="hidden" name="init_register" value="1">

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

            <?php elseif ($step == 2): ?>
                <div style="text-align: center; margin-bottom: 20px;">
                    <h2 style="font-family: 'Orbitron'; color: var(--droid-green);">SECURITY CHECK</h2>
                    <p style="font-family: 'Share Tech Mono'; color: #888;">// VERIFICATION REQUIRED</p>
                </div>

                <div style="background: rgba(57, 255, 20, 0.05); padding: 15px; border: 1px dashed var(--droid-green); margin-bottom: 25px; text-align: left; font-family: 'Fira Code', monospace; font-size: 0.95rem; color: #ccc;">
                    <span style="color: var(--droid-green);">SYSTEM MSG:</span> We have sent this OTP <strong style="color: white; font-size: 1.1em;"><?php echo $generated_otp; ?></strong> to <b><?php echo htmlspecialchars($email); ?></b>. Please! Check your Mails and Submit the OTP.
                </div>

                <?php if (isset($errors['otp'])): ?>
                    <div class="error-msg" style="margin-bottom: 20px; text-align:center; animation: text-flicker 2s infinite;">
                        <?php echo $errors['otp']; ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <input type="hidden" name="verify_otp" value="1">

                    <input type="hidden" name="h_username" value="<?php echo htmlspecialchars($username); ?>">
                    <input type="hidden" name="h_email" value="<?php echo htmlspecialchars($email); ?>">
                    <input type="hidden" name="h_password" value="<?php echo htmlspecialchars($hashed_password_carry); ?>">
                    <input type="hidden" name="h_otp" value="<?php echo $generated_otp; ?>">

                    <div class="form-group">
                        <label class="form-label" style="text-align: center;">ENTER 6-DIGIT CODE</label>
                        <input type="text" name="otp_input" class="form-input" style="text-align: center; font-size: 1.5rem; letter-spacing: 5px;" maxlength="6" autofocus required autocomplete="off">
                    </div>

                    <button type="submit" class="primary-btn" style="width: 100%; margin-top: 10px;">
                        CONFIRM
                    </button>
                </form>

                <div class="auth-footer">
                    <a href="register.php">ABORT SEQUENCE</a>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <script src="/static/stars.js"></script>
</body>
</html>