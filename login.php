<?php

session_start();
require 'includes/db.php';

$error = '';
$needsVerification = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

   
    if (!$user || !password_verify($password, $user['password'])) {
        $error = 'Invalid email or password.';
    } elseif (!$user['is_verified']) {
        $needsVerification = true;
        $error = 'Please verify your email before logging in.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        header('Location: dashboard.php'); 
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In</title>
</head>
<body>
    <h1>Log In</h1>

    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
        <?php if ($needsVerification): ?>
            <p><a href="resend.php">Resend verification email</a></p>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Email:
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </label><br>

        <label>Password:
            <input type="password" name="password" required>
        </label><br>
        <p><a href="forgot_password.php">Forgot password?</a></p>

        <button type="submit">Log In</button>
    </form>

    <p><a href="register.php">Need an account? Register</a></p>
</body>
</html>