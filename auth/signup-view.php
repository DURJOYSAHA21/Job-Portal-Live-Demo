<?php
require_once __DIR__ . "/../csrf.php";

$errors = $_SESSION["signup_errors"] ?? [];
$old = $_SESSION["signup_old"] ?? [];
unset($_SESSION["signup_errors"], $_SESSION["signup_old"]);

$role = $old["role"] ?? ($_GET["role"] ?? "seeker");
$roles = [
    "seeker" => ["Job seeker", "Find jobs & apply"],
    "employer" => ["Employer", "Post jobs & hire"],
    "recruiter" => ["Recruiter", "Place candidates"],
];

function fieldError($errors, $key)
{
    return isset($errors[$key]) ? '<p class="field-error">' . htmlspecialchars($errors[$key]) . "</p>" : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account - HireHub</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body>
    <main class="auth-card wide">
        <a href="../index.php" class="brand">
            <span class="brand-icon">H</span>
            <span class="brand-name">HIREHUB</span>
        </a>
        <h1>Create your account</h1>
        <p class="lead">Employer and recruiter accounts are checked by an admin before they go live.</p>

        <form method="post" action="signup-controller.php" novalidate>
            <?php echo csrf_field(); ?>
            <fieldset class="role-picker">
                <legend>I am a</legend>
                <?php foreach ($roles as $value => [$label, $desc]): ?>
                    <label class="role-option">
                        <input type="radio" name="role" value="<?php echo $value; ?>" <?php echo $role === $value ? "checked" : ""; ?>>
                        <span><?php echo $label; ?><small><?php echo $desc; ?></small></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <?php echo fieldError($errors, "role"); ?>

            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>" autocomplete="name" required>
            <?php echo fieldError($errors, "name"); ?>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>" autocomplete="email" required>
            <?php echo fieldError($errors, "email"); ?>

            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>" autocomplete="tel" required>
            <?php echo fieldError($errors, "phone"); ?>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <p class="hint">At least 8 characters with an uppercase letter, a lowercase letter, a number and a symbol.</p>
            <?php echo fieldError($errors, "password"); ?>

            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
            <?php echo fieldError($errors, "confirm_password"); ?>

            <button type="submit" class="btn-primary">Create account</button>
        </form>

        <p class="switch">Already have an account? <a href="login-view.php">Sign in</a></p>
    </main>
</body>
</html>
