<?php
// CSRF protection shared by every module (durjoy, prachi, progga).
//
// Each module's db.php loads this file, and every controller loads db.php,
// so every POST request is checked here before the controller does anything.
// Forms add the token with csrf_field(), AJAX calls send it in the
// X-CSRF-Token header (read from csrf_meta()), and the few GET links that
// change data add it with csrf_query() and call csrf_check() themselves.

require_once __DIR__ . "/errors.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Give the session cookie safer settings: HttpOnly (JavaScript can't read
// it, so an XSS bug can't steal the login) and SameSite=Lax. PHP only accepts
// these before session_start(), and every page starts its own session, so
// instead the Set-Cookie header PHP is about to send is rewritten just before
// the response goes out. This also covers the new id from
// session_regenerate_id() at login, even when the page ends with exit().
header_register_callback(function () {
    $cookies = [];
    foreach (headers_list() as $header) {
        if (stripos($header, "Set-Cookie:") === 0) {
            $cookies[] = $header;
        }
    }
    if (!$cookies) {
        return;
    }
    header_remove("Set-Cookie");
    $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    foreach ($cookies as $cookie) {
        if (stripos($cookie, "Set-Cookie: " . session_name() . "=") === 0 && stripos($cookie, "httponly") === false) {
            $cookie .= "; HttpOnly; SameSite=Lax" . ($secure ? "; Secure" : "");
        }
        header($cookie, false);
    }
});

function csrf_token()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

// Hidden input for a <form method="post">.
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// <meta> tag for pages whose JavaScript sends AJAX requests.
function csrf_meta()
{
    return '<meta name="csrf-token" content="' . csrf_token() . '">';
}

// "csrf_token=..." for a GET link that changes data.
function csrf_query()
{
    return "csrf_token=" . csrf_token();
}

// Stop the request unless it carries this session's token.
function csrf_check()
{
    $sent = $_POST["csrf_token"] ?? $_GET["csrf_token"] ?? $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit("Invalid or missing security token. Please go back, reload the page and try again.");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrf_check();
}
