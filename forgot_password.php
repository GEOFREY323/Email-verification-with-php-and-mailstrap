<?php

require 'includes/db.php';
require 'mailer.php';

$message = '';
$isSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            // Don't reveal whether email exists (security best practice)
            $message = 'If that email is registered, you will receive a password reset link.';
            $isSuccess = true;
        } else {
            // Generate reset token
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Store reset token in database
            $stmt = $pdo->prepare('UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?');
            $stmt->execute([$token, $expires, $user['id']]);

            try {
                sendPasswordResetEmail($email, $token);
                $message = 'If that email is registered, you will receive a password reset link.';
                $isSuccess = true;
            } catch (\Throwable $e) {
                $message = 'An error occurred. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
</head>
<body>
    <h1>Forgot Password</h1>

    <?php if ($message): ?>
        <p style="color:<?= $isSuccess ? 'green' : 'red' ?>;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (!$isSuccess || $message === ''): ?>
        <p>Enter your email address and we'll send you a link to reset your password.</p>

        <form method="post" action="forgot_password.php">
            <label>Email:
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </label><br>

            <button type="submit">Send Reset Link</button>
        </form>
    <?php endif; ?>

    <p><a href="login.php">Back to login</a></p>
</body>
</html>
