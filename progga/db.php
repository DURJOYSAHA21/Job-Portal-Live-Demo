<?php
require_once __DIR__ . "/../csrf.php";

class Database
{
    public function connect()
    {
        $config = require __DIR__ . "/../config.php";
        $conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"],
            $config["port"]
        );

        if ($conn->connect_error) {
            error_log("DB connection failed: " . $conn->connect_error);
            die("Database connection failed. Please try again later.");
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
