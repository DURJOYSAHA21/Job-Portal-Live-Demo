<?php
// Merged login: one form for every role.
// Checks the password once, then starts exactly the session the user's own
// module would start (same keys as durjoy / prachi / progga login controllers)
// and sends them to that module's dashboard.
require_once __DIR__ . "/../csrf.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login-view.php");
    exit();
}

function backToLogin($message, $email)
{
    $_SESSION["auth_error"] = $message;
    $_SESSION["auth_email"] = $email;
    header("Location: login-view.php");
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    backToLogin("Please enter your email and password.", $email);
}

$config = require __DIR__ . "/../config.php";
$conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"], $config["port"]);
$conn->set_charset("utf8mb4");
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

// Spaces around a copied password are ignored, like the employer/recruiter
// logins do (they trim the password on sign-up and on login).
$passwordOk = $user && (password_verify($password, $user["password_hash"])
    || (trim($password) !== $password && password_verify(trim($password), $user["password_hash"])));
if (!$passwordOk) {
    backToLogin("Invalid email or password.", $email);
}
if ((int)$user["is_active"] !== 1) {
    backToLogin("Your account has been suspended.", $email);
}

// A clean session for this user only, so no other role's data stays behind.
$_SESSION = [];
session_regenerate_id(true);
$_SESSION["merged_login"] = true;
unset($user["password_hash"]);

switch ($user["role"]) {
    case "employer":
    case "recruiter":
        // Same keys as durjoy/controller/login-controller.php and recruiter-login-controller.php
        $_SESSION["user"] = $user;
        $_SESSION["user_role"] = $user["role"];
        $_SESSION["is_verified"] = (int)$user["is_verified"];
        $_SESSION["success"] = "Login successful.";
        $folder = $user["role"] === "employer" ? "../durjoy/view/" : "../durjoy/view/recruiter/";
        $dashboard = $user["role"] === "employer" ? "dashboard-view.php" : "recruiter-dashboard-view.php";
        header("Location: " . $folder . ((int)$user["is_verified"] === 1 ? $dashboard : "register/waiting-view.php"));
        exit();

    case "seeker":
        // Same keys as prachi/Controller/login_controller.php
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];
        $_SESSION["role"] = "seeker";
        header("Location: ../prachi/Controller/seeker_dashboard_controller.php");
        exit();

    case "admin":
        // Same keys as progga/controller/login-controller.php
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];
        $_SESSION["role"] = "admin";
        header("Location: ../progga/controller/admin-dashboard-controller.php");
        exit();
}

$_SESSION = [];
backToLogin("This account has an unknown role.", $email);
