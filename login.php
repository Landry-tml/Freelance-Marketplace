<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: projects.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple Mock Login
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['user'] = 'Landry';
        header("Location: projects.php");
        exit();
    } else {
        $error = "Invalid credentials. Use admin / password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Freelance Marketplace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-wrapper">
    <div class="card login-card">
        <h1 class="login-title">Welcome Back</h1>
        <?php if ($error): ?>
            <div style="color: var(--danger); margin-bottom: 1rem; text-align: center; font-size: 0.875rem;">
                <?= $error ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="admin" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem;">
            Don't have an account? <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 500;">Sign up</a>
        </p>
    </div>
</body>
</html>
