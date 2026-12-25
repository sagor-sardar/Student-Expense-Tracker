<?php

require_once __DIR__ . "/../auth.php";

postOnly();

session_unset();

setcookie(session_name(), "", [
    "expires" => time() - 3600,
    "path" => session_get_cookie_params()["path"],
    "httponly" => true,
    "samesite" => "Lax"
]);

session_destroy();

header("Location: ../View/login.php", true, 303);
exit;