<?php
// Merged sign-up: one form for job seekers, employers and recruiters.
// Creates the account the same way each module's own registration does, then
// continues into that module's next step:
//   seeker    -> like prachi/Controller/register_controller.php  -> sign in
//   employer  -> like durjoy/controller/personal-info-controller.php -> company info
//   recruiter -> like durjoy/controller/recruiter/recruiter-personal-info-controller.php -> agency info
require_once __DIR__ . "/../csrf.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup-view.php");
    exit();
}

$role = $_POST["role"] ?? "";
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";
$errors = [];

if (!in_array($role, ["seeker", "employer", "recruiter"], true)) {
    $errors["role"] = "Please choose an account type.";
}
if ($name === "") {
    $errors["name"] = "Please enter your name.";
} elseif (mb_strlen($name) > 150) {
    $errors["name"] = "Name is too long.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $errors["email"] = "Please enter a valid email address.";
}
if (!preg_match('/^\+?[0-9 -]{7,20}$/', $phone)) {
    $errors["phone"] = "Please enter a valid phone number.";
}
if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)
    || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)) {
    $errors["password"] = "At least 8 characters with an uppercase letter, a lowercase letter, a number and a symbol.";
} elseif (trim($password) !== $password) {
    $errors["password"] = "Password can't start or end with a space.";
} elseif ($password !== $confirm) {
    $errors["confirm_password"] = "Passwords do not match.";
}

$config = require __DIR__ . "/../config.php";
$conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"], $config["port"]);
$conn->set_charset("utf8mb4");

if (!isset($errors["email"])) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        $errors["email"] = "This email is already registered. Please sign in instead.";
    }
    $stmt->close();
}

if ($errors) {
    $conn->close();
    $_SESSION["signup_errors"] = $errors;
    $_SESSION["signup_old"] = ["role" => $role, "name" => $name, "email" => $email, "phone" => $phone];
    header("Location: signup-view.php");
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);
if ($role === "seeker") {
    // Seekers are active and verified straight away (same as Prachi's module).
    $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, phone, role, is_active, is_verified, created_at)
                            VALUES (?, ?, ?, ?, 'seeker', 1, 1, NOW())");
    $stmt->bind_param("ssss", $name, $email, $hash, $phone);
} else {
    // Employers and recruiters wait for admin approval (is_verified defaults to 0).
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $hash, $role);
}
$stmt->execute();
$newId = $conn->insert_id;
$stmt->close();
$conn->close();

if ($role === "seeker") {
    $_SESSION["auth_success"] = "Account created. Please sign in.";
    $_SESSION["auth_email"] = $email;
    header("Location: login-view.php");
    exit();
}

// Employers and recruiters continue straight into their module's next step,
// logged in the same way their own registration logs them in.
$_SESSION = [];
session_regenerate_id(true);
$_SESSION["merged_login"] = true;
if ($role === "employer") {
    $_SESSION["user"] = ["fullname" => $name, "email" => $email, "phone" => $phone, "id" => $newId, "role" => "employer"];
    $_SESSION["success"] = "Registration successful.";
    header("Location: ../durjoy/view/register/company-info-view.php");
} else {
    $_SESSION["user"] = ["fullname" => $name, "email" => $email, "id" => $newId, "role" => "recruiter"];
    $_SESSION["user_role"] = "recruiter";
    header("Location: ../durjoy/view/recruiter/register/recruiter-agency-info-view.php");
}
exit();
