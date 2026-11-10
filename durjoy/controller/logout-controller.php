<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
$merged = !empty($_SESSION['merged_login']);
session_destroy();
header("Location: " . ($merged ? "../../auth/login-view.php" : "../view/login-view.php"));
exit();