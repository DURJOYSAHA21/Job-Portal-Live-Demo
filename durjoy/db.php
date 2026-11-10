<?php 
require_once __DIR__ . "/../csrf.php";
   
    function connect()
    {
        $config = require __DIR__ . "/../config.php";
        $servername = $config["host"];
        $username = $config["username"];
        $password = $config["password"];
        $db_name = $config["db_name"];
        $conn =new mysqli($servername, $username, $password, $db_name, $config["port"]);
        $conn->set_charset("utf8mb4");
        return $conn;
    }



?>