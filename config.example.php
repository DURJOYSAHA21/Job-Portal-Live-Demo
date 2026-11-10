<?php
// Database settings for every module (durjoy, prachi, progga).
// Copy this file to config.php and fill in your own values.
// config.php is listed in .gitignore, so real passwords never reach GitHub.
return [
    "host"     => "localhost",
    "port"     => 3306,
    "username" => "root",
    "password" => "",
    "db_name"  => "job_portal_project",

    // true on your own computer: show PHP errors on the page.
    // false on hosting: visitors see a short message, details go to the error log.
    "debug"    => false,
];
