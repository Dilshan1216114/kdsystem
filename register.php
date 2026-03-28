<?php
// register.php
include 'includes/db_connect.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if user already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $error = 'Username or Email already taken.';
        } else {
            // Hash password and Save User
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = 'Account created successfully. <a href="login.php" style="color: var(--primary);">Login here.</a>';
            } else {
                $error = 'Error creating account. Please try again.';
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
    <title>Register | KD System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    <div class="glow-bg"></div>
    
    <div class="auth-container">
        <form action="register.php" method="POST" class="auth-form animate-on-scroll">
            <h2 style="text-align: center; margin-bottom: 10px; font-size: 2rem;">Create Account.</h2>
            <p style="text-align: center; color: var(--text-dim); margin-bottom: 30px;">Join the elite marketplace today.</p>

            <?php if ($error): ?>
                <div style="background: rgba(255, 64, 129, 0.1); border: 1px solid var(--accent); color: var(--accent); padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background: rgba(0, 209, 255, 0.1); border: 1px solid var(--secondary); color: var(--secondary); padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Choose a username" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Min. 8 characters" required minlength="8">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border-radius: 12px; height: 50px;">Sign Up</button>
            
            <p style="text-align: center; margin-top: 30px; font-size: 0.9rem; color: var(--text-dim);">
                Already have an account? <a href="login.php" style="color: var(--primary); text-decoration: none;">Login instead.</a>
            </p>
        </form>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
