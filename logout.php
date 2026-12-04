<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("invalad request");
}
if (!session_start([
    "use_strict_mode" => 1,
    "cookie_httponly" => 1,
    "cookie_samesite" => "lax",
    "cookie_secure" => 0
])) {
    http_response_code(500);
    exit("error session");
}
session_unset();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
session_destroy();
header("Location:login.html", true, 303);
exit;
