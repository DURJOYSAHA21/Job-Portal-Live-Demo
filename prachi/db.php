<?php
require_once __DIR__ . "/../csrf.php";
$config = require __DIR__ . "/../config.php";
$host = $config["host"];
$username = $config["username"];
$password = $config["password"];
$db_name = $config["db_name"];

$conn = new mysqli($host, $username, $password, $db_name, $config["port"]);

if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Database connection failed. Please try again later.");
}
$conn->set_charset("utf8mb4");
?>