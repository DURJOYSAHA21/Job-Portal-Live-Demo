<?php
require_once __DIR__ . "/../csrf.php";

$error = $_SESSION["auth_error"] ?? "";
$success = $_SESSION["auth_success"] ?? "";
$oldEmail = $_SESSION["auth_email"] ?? "";
unset($_SESSION["auth_error"], $_SESSION["auth_success"], $_SESSION["auth_email"]);

// Fictional seed accounts (database/seed.sql), also listed on the landing page.
$demoAccounts = [
    ["Job seeker", "prachi@gmail.com", "Prachi12@"],
    ["Employer", "durjoy@gmail.com", "Durjoy12@"],
    ["Recruiter", "durjoy.recruiter@gmail.com", "Durjoy12@"],
    ["Admin", "progga@gmail.com", "Progga12@"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - HireHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <div class="auth">
        <main class="auth-form-side">
            <header class="auth-top">
                <a href="../index.php" class="brand">
                    <span class="brand-mark" aria-hidden="true"></span>
                    <span class="brand-name">hirehub</span>
                </a>
                <a href="../index.php" class="back-link">&larr; Back to home</a>
            </header>

            <div class="auth-body">
                <h1>Welcome <em>back.</em></h1>
                <p class="lead">One sign-in for job seekers, employers, recruiters and admins. We'll take you to the right dashboard.</p>

                <?php if ($error): ?>
                    <div class="alert alert-error" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success" role="status"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="post" action="login-controller.php" novalidate>
                    <?php echo csrf_field(); ?>

                    <div class="field">
                        <label for="email">Email</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($oldEmail); ?>"
                                   placeholder="you@example.com" autocomplete="email" required autofocus>
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                            <input type="password" id="password" name="password" placeholder="Your password"
                                   autocomplete="current-password" required>
                            <button type="button" class="toggle-pass" aria-controls="password" aria-label="Show password">Show</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        Sign in
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>

                <div class="demo-box">
                    <p class="demo-title">Just looking around? Use a demo account</p>
                    <div class="demo-chips">
                        <?php foreach ($demoAccounts as [$label, $demoEmail, $demoPass]): ?>
                            <button type="button" class="chip" data-email="<?php echo $demoEmail; ?>" data-pass="<?php echo $demoPass; ?>">
                                <?php echo $label; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <p class="demo-note">Fills the form with a fictional account. Then press Sign in.</p>
                </div>

                <p class="switch">New to HireHub? <a href="signup-view.php">Create an account</a></p>
            </div>
        </main>

        <aside class="auth-visual" aria-hidden="true">
            <div class="visual-inner">
                <div class="mock mock-job">
                    <div class="mock-row">
                        <span class="logo-dot">N</span>
                        <div>
                            <strong>Backend Developer (PHP)</strong>
                            <small>Nexus Soft Ltd &middot; Dhaka</small>
                        </div>
                    </div>
                    <div class="tags"><span>Full time</span><span>Mid level</span><span>&#2547;60k&ndash;90k</span></div>
                </div>

                <div class="mock mock-pipeline">
                    <small class="mock-label">Your application</small>
                    <ol class="pipe">
                        <li class="done">Submitted</li>
                        <li class="done">Reviewed</li>
                        <li class="now">Shortlisted</li>
                        <li>Interview</li>
                        <li>Hired</li>
                    </ol>
                </div>

                <div class="mock mock-toast">
                    <span class="pulse"></span>
                    <div>
                        <strong>New message from Nexus Soft</strong>
                        <small>"Are you free for an interview on Sunday?"</small>
                    </div>
                </div>

                <div class="visual-copy">
                    <h2>Pick up right where you <em>left off.</em></h2>
                    <p>Applications, applicants, clients and reports: all waiting in your dashboard.</p>
                </div>
            </div>
        </aside>
    </div>

    <script src="auth.js"></script>
</body>
</html>
