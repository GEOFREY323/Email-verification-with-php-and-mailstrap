<?php

require 'includes/db.php';

$token = $_GET['token'] ?? '';
$message = '';
$isValid = false;

if ($token === '') {
    $message = 'No verification token provided.';
} else {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE verification_token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        $message = 'This verification link is invalid or has already been used.';
    } elseif (strtotime($user['token_expires_at']) < time()) {
        $message = 'This verification link has expired. Please request a new one.';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET is_verified = 1, verification_token = NULL, token_expires_at = NULL WHERE id = ?');
        $stmt->execute([$user['id']]);
        $isValid = true;
        $message = 'Your account has been verified! You can now log in.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Account</title>
</head>
<body>
    <h1>Account Verification</h1>
    <p><?= htmlspecialchars($message) ?></p>

    <?php if ($isValid): ?>
        <p><a href="login.php">Go to login</a></p>
    <?php else: ?>
        <p><a href="resend.php">Resend verification email</a></p>
    <?php endif; ?>
</body>
</html>