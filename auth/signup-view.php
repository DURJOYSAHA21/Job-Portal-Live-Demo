<?php
require_once __DIR__ . "/../csrf.php";

$errors = $_SESSION["signup_errors"] ?? [];
$old = $_SESSION["signup_old"] ?? [];
unset($_SESSION["signup_errors"], $_SESSION["signup_old"]);

$roles = [
    "seeker" => ["Job seeker", "Find jobs & apply", '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>'],
    "employer" => ["Employer", "Post jobs & hire", '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/>'],
    "recruiter" => ["Recruiter", "Place candidates", '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>'],
];
$role = $old["role"] ?? ($_GET["role"] ?? "seeker");
if (!isset($roles[$role])) {
    $role = "seeker";
}

function fieldError($errors, $key)
{
    return isset($errors[$key]) ? '<p class="field-error">' . htmlspecialchars($errors[$key]) . "</p>" : "";
}

function invalid($errors, $key)
{
    return isset($errors[$key]) ? ' aria-invalid="true"' : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account - HireHub</title>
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
                <h1>Create your <em>account.</em></h1>
                <p class="lead">Free, and takes about a minute.</p>

                <form method="post" action="signup-controller.php" novalidate>
                    <?php echo csrf_field(); ?>

                    <fieldset class="role-picker">
                        <legend>I want to join as</legend>
                        <?php foreach ($roles as $value => [$label, $desc, $icon]): ?>
                            <label class="role-option">
                                <input type="radio" name="role" value="<?php echo $value; ?>" <?php echo $role === $value ? "checked" : ""; ?>>
                                <span class="role-card">
                                    <span class="role-check" aria-hidden="true"></span>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; ?></svg>
                                    <strong><?php echo $label; ?></strong>
                                    <small><?php echo $desc; ?></small>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                    <?php echo fieldError($errors, "role"); ?>
                    <p class="approval-note" id="approval-note" <?php echo $role === "seeker" ? "hidden" : ""; ?>>
                        Next you'll add your company or agency details. An admin approves new employer and recruiter accounts before they go live.
                    </p>

                    <div class="grid-2">
                        <div class="field">
                            <label for="name">Full name</label>
                            <div class="input-wrap">
                                <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>"
                                       placeholder="Your name" autocomplete="name" required<?php echo invalid($errors, "name"); ?>>
                            </div>
                            <?php echo fieldError($errors, "name"); ?>
                        </div>

                        <div class="field">
                            <label for="phone">Phone</label>
                            <div class="input-wrap">
                                <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>"
                                       placeholder="+880 1XXX XXXXXX" autocomplete="tel" required<?php echo invalid($errors, "phone"); ?>>
                            </div>
                            <?php echo fieldError($errors, "phone"); ?>
                        </div>
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>"
                                   placeholder="you@example.com" autocomplete="email" required<?php echo invalid($errors, "email"); ?>>
                        </div>
                        <?php echo fieldError($errors, "email"); ?>
                    </div>

                    <div class="grid-2">
                        <div class="field">
                            <label for="password">Password</label>
                            <div class="input-wrap">
                                <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                                <input type="password" id="password" name="password" placeholder="Password"
                                       autocomplete="new-password" required aria-describedby="pw-rules"<?php echo invalid($errors, "password"); ?>>
                                <button type="button" class="toggle-pass" aria-controls="password" aria-label="Show password">Show</button>
                            </div>
                        </div>

                        <div class="field">
                            <label for="confirm_password">Confirm password</label>
                            <div class="input-wrap">
                                <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Type it again"
                                       autocomplete="new-password" required<?php echo invalid($errors, "confirm_password"); ?>>
                            </div>
                            <p class="match" id="match" aria-live="polite"></p>
                        </div>
                    </div>
                    <?php echo fieldError($errors, "password"); ?>
                    <?php echo fieldError($errors, "confirm_password"); ?>

                    <div class="strength" id="pw-rules">
                        <div class="meter"><span id="meter-bar"></span></div>
                        <ul class="rules">
                            <li data-rule="len">8+ characters</li>
                            <li data-rule="upper">Uppercase</li>
                            <li data-rule="lower">Lowercase</li>
                            <li data-rule="num">Number</li>
                            <li data-rule="sym">Symbol</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn-primary">
                        Create account
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>

                <p class="switch">Already have an account? <a href="login-view.php">Sign in</a></p>
            </div>
        </main>

        <aside class="auth-visual" aria-hidden="true">
            <div class="visual-inner">
                <div class="perk-panel" data-for="seeker" <?php echo $role === "seeker" ? "" : "hidden"; ?>>
                    <span class="perk-badge">For job seekers</span>
                    <h2>Your next job, <em>without the chaos.</em></h2>
                    <ul class="perks">
                        <li><strong>Live job search</strong>Filter by category, location, type and salary as you type.</li>
                        <li><strong>One-click apply</strong>Upload your PDF résumé once, use it everywhere.</li>
                        <li><strong>Job alerts</strong>Get notified the moment a matching role is posted.</li>
                    </ul>
                </div>
                <div class="perk-panel" data-for="employer" <?php echo $role === "employer" ? "" : "hidden"; ?>>
                    <span class="perk-badge">For employers</span>
                    <h2>Hire faster, with a pipeline that's <em>always clear.</em></h2>
                    <ul class="perks">
                        <li><strong>Post in minutes</strong>Publish, close, repost or save jobs as drafts.</li>
                        <li><strong>Track every applicant</strong>Move people from submitted to hired in one place.</li>
                        <li><strong>See what works</strong>Company and per-job analytics.</li>
                    </ul>
                </div>
                <div class="perk-panel" data-for="recruiter" <?php echo $role === "recruiter" ? "" : "hidden"; ?>>
                    <span class="perk-badge">For recruiters</span>
                    <h2>Every client and candidate <em>in one view.</em></h2>
                    <ul class="perks">
                        <li><strong>Client companies</strong>Post and manage jobs on behalf of each client.</li>
                        <li><strong>Candidate search</strong>Find people by skill and experience, then reach out.</li>
                        <li><strong>One pipeline</strong>Placements and reports across all clients.</li>
                    </ul>
                </div>

                <div class="mock mock-stats">
                    <div><strong>4</strong><small>dashboards</small></div>
                    <div><strong>6</strong><small>hiring stages</small></div>
                    <div><strong>1</strong><small>login for all</small></div>
                </div>
            </div>
        </aside>
    </div>

    <script src="auth.js"></script>
</body>
</html>
