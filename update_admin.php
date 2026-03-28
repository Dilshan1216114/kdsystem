<?php
require_once 'includes/db_connect.php';

$new_user = '@Dilshan%';
$new_pass = '#Darshana4002/*';
$hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);

try {
    // Check if admin user exists (by role)
    $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE role = 'admin' LIMIT 1");
    if ($stmt->execute([$new_user, $hashed_pass])) {
        if ($stmt->rowCount() > 0) {
            echo "Admin credentials updated successfully!\n";
            echo "New Username: $new_user\n";
        } else {
            // If no admin user yet, insert one
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, 'admin@kdsystem.com', ?, 'admin')");
            $stmt->execute([$new_user, $hashed_pass]);
            echo "Admin user created successfully!\n";
        }
    }
} catch (PDOException $e) {
    echo "Error updating admin: " . $e->getMessage();
}
?>
