<?php

require  'includes/db.php';
require 'mailer.php';

$message = '';
$isError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        $message = 'If that email is registered and unverified, a new link has been sent.';
    } elseif ($user['is_verified']) {
        $message = 'That account is already verified. You can log in.';
    } else {
        $lastResend = $user['last_resend_at'];
        if ($lastResend && (time() - strtotime($lastResend)) < 60) {
            $wait = 60 - (time() - strtotime($lastResend));
            $message = "Please wait {$wait} more second(s) before requesting another email.";
            $isError = true;
        } else {
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $stmt = $pdo->prepare(
                'UPDATE users
                 SET verification_token = ?, token_expires_at = ?, last_resend_at = NOW()
                 WHERE id = ?'
            );
            $stmt->execute([$token, $expires, $user['id']]);

            try {
                sendVerificationEmail($email, $token);
                $message = 'A new verification link has been sent to your email.';
            } catch (\Throwable $e) {
                $message = 'Could not send the email right now. Please try again shortly.';
                $isError = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resend Verification Email</title>
</head>
<body>
    <h1>Resend Verification Email</h1>

    <?php if ($message): ?>
        <p style="color: <?= $isError ? 'red' : 'green' ?>;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post" action="resend.php">
        <label>Email:
            <input type="email" name="email" required>
        </label><br>
        <button type="submit">Resend Verification Email</button>
    </form>

    <p><a href="login.php">Back to login</a></p>
</body>
</html>