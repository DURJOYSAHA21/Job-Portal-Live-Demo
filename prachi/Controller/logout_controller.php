<?php
session_start();
$merged = !empty($_SESSION["merged_login"]);
session_destroy();
header("Location: " . ($merged ? "../../auth/login-view.php" : "../View/login_view.php"));
exit();
?>