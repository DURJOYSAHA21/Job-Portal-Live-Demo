<?php
require_once __DIR__ . "/../csrf.php";

$error = $_SESSION["auth_error"] ?? "";
$success = $_SESSION["auth_success"] ?? "";
$oldEmail = $_SESSION["auth_email"] ?? "";
unset($_SESSION["auth_error"], $_SESSION["auth_success"], $_SESSION["auth_email"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - HireHub</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <main class="auth-card">
        <a href="../index.php" class="brand">
            <span class="brand-icon">H</span>
            <span class="brand-name">HIREHUB</span>
        </a>
        <h1>Sign in</h1>
        <p class="lead">One login for employers, recruiters, job seekers and admins.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post" action="login-controller.php" novalidate>
            <?php echo csrf_field(); ?>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($oldEmail); ?>"
                   autocomplete="email" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>

            <button type="submit" class="btn-primary">Sign in</button>
        </form>

        <p class="switch">New to HireHub? <a href="signup-view.php">Create an account</a></p>
        <p class="switch">
            <a href="../index.php">&larr; Back to portal choice</a>
        </p>
    </main>
</body>
</html>
