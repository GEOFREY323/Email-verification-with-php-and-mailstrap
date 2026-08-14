<?php

require 'includes/db.php';

$token = $_GET['token'] ?? '';
$message = '';
$isValid = false;
$user = null;

if ($token === '') {
    $message = 'No password reset token provided.';
} else {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE reset_token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        $message = 'This password reset link is invalid or has already been used.';
    } elseif (strtotime($user['reset_token_expires_at']) < time()) {
        $message = 'This password reset link has expired. Please request a new one.';
    } else {
        $isValid = true;
    }
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isValid) {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?');
        $stmt->execute([$hashedPassword, $user['id']]);
        
        $success = true;
        $message = 'Your password has been reset successfully!';
        $isValid = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>
<body>
    <h1>Reset Password</h1>
    
    <?php if ($message): ?>
        <p style="color:<?= $success ? 'green' : 'red' ?>;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p><a href="login.php">Go to login</a></p>
    <?php elseif ($isValid): ?>
        <?php if ($error): ?>
            <p style="color:red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" action="reset_password.php?token=<?= htmlspecialchars($_GET['token'] ?? '') ?>">
            <label>New Password:
                <input type="password" name="password" required minlength="8">
            </label><br>

            <label>Confirm Password:
                <input type="password" name="confirm_password" required minlength="8">
            </label><br>

            <button type="submit">Reset Password</button>
        </form>
    <?php else: ?>
        <p><a href="forgot_password.php">Request a new password reset link</a></p>
    <?php endif; ?>
</body>
</html>
