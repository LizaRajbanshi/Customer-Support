<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Customer Support Ticket System</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <h1>Customer Support Ticket System</h1>
        <p class="subtitle">Login to your account</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?url=auth/login">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="login" placeholder="Name or Email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <!-- Add Register Link -->
        <p style="margin-top:15px; text-align:center;">
            No account? 
            <a href="index.php?url=auth/register">Register</a>
        </p>

        <p class="footer-text">
            © 2026 Customer Support Ticket System
        </p>
    </div>
</div>

</body>
</html>
