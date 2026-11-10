<?php
// Error handling shared by every module (csrf.php loads this file, and every
// page loads csrf.php through db.php).
//
// config.php "debug" => true  shows PHP errors on the page (your own computer).
// config.php "debug" => false hides them from visitors (hosting): they get a
// short message, and the details go to the server's PHP error log instead.
//
// Wrapped in a function so no variables leak into the pages that load it.

(function () {
    $config = require __DIR__ . "/config.php";
    $debug = !empty($config["debug"]);

    error_reporting(E_ALL);
    ini_set("display_errors", $debug ? "1" : "0");
    ini_set("log_errors", "1");

    if (!$debug) {
        set_exception_handler(function ($e) {
            error_log("Uncaught " . get_class($e) . ": " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
            if (!headers_sent()) {
                http_response_code(500);
            }
            echo "Something went wrong. Please try again later.";
        });
    }
})();
