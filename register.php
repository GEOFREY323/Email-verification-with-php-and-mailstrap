<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'includes/db.php';
require 'mailer.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'That email is already registered.';
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $token   = bin2hex(random_bytes(32));       
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $pdo->prepare('INSERT INTO users (email, password, verification_token, token_expires_at) VALUES (?, ?, ?, ?)');
        $stmt->execute([$email, $hashedPassword, $token, $expires]);

        try {
            sendVerificationEmail($email, $token);
            $success = true;
        } catch (\Throwable $e) {
            $errors[] = 'Your account was created, but the verification email could not be sent. '
                . 'Please try the "Resend verification email" option in a moment.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h1>Create an account</h1>

    <?php if ($success): ?>
        <p><strong>Check your inbox!</strong> We've sent a verification link to your email.You must verify before you can log in.</p>
    <?php else: ?>

        <?php if ($errors): ?>
            <ul style="color:red;">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="register.php">
            <label>Email:
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </label><br>

            <label>Password:
                <input type="password" name="password" required minlength="8">
            </label><br>

            <label>Confirm Password:
                <input type="password" name="confirm_password" required minlength="8">
            </label><br>

            <button type="submit">Register</button>
        </form>

    <?php endif; ?>

    <p><a href="login.php">Already have an account? Log in</a></p>
</body>
</html>