<?php
// login.php
include 'includes/db_connect.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | KD System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
    <div class="glow-bg"></div>
    
    <div class="auth-container">
        <form action="login.php" method="POST" class="auth-form animate-on-scroll">
            <h2 style="text-align: center; margin-bottom: 10px; font-size: 2rem;">Welcome Back.</h2>
            <p style="text-align: center; color: var(--text-dim); margin-bottom: 30px;">Login to access your projects.</p>

            <?php if ($error): ?>
                <div style="background: rgba(255, 64, 129, 0.1); border: 1px solid var(--accent); color: var(--accent); padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; border-radius: 12px; height: 50px;">Sign In</button>
            
            <p style="text-align: center; margin-top: 30px; font-size: 0.9rem; color: var(--text-dim);">
                Don't have an account? <a href="register.php" style="color: var(--primary); text-decoration: none;">Create one.</a>
            </p>
        </form>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
