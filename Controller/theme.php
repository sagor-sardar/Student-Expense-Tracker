<?php

require_once __DIR__ . "/../auth.php";

requireLogin();
postOnly();

$currentTheme = $_COOKIE["theme"] ?? "light";

if ($currentTheme === "dark") {

    $newTheme = "light";

} else {

    $newTheme = "dark";

}

setcookie("theme", $newTheme, [
    "expires" => time() + (86400 * 30),
    "path" => "/StudentExpenseTracker/",
    "httponly" => true,
    "samesite" => "Lax"
]);

header("Location: ../View/dashboard.php", true, 303);

exit;