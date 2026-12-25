<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$email = strtolower(textInput($_POST, "email"));
$password = $_POST["password"] ?? "";
$user = null;


if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254 &&
    is_string($password) && strlen($password) <= 72 && strpos($password, "\0") === false) {
    $user = findUserByEmail($conn, $email);
}

if ($user === false) {

    $loginError = "Could not check your account.";

} elseif (!$user || !password_verify(
    $password, $user["password_hash"]
)) {

    $loginError = "Incorrect email or password.";

} elseif (($user["role"] ?? "") !== "student") {

    $loginError = "Incorrect email or password.";

} else {
    session_regenerate_id(true);
    $_SESSION["LoggedInId"] = (int) $user["id"];
    $_SESSION["LoggedInName"] = $user["name"];
    $_SESSION["Role"] = $user["role"];
    unset($_SESSION["CsrfToken"]);

    $cookiePath = rtrim(dirname(dirname($_SERVER["SCRIPT_NAME"])), "/") . "/View/";
    $remember = isset($_POST["remember"]);
    $expires = $remember ? time() + 86400 * 7 : time() - 3600;
    setcookie("RememberedEmail", $remember ? $user["email"] : "", [
        "expires" => $expires,
        "path" => $cookiePath,
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    header("Location: ../View/dashboard.php", true, 303);
    exit;
}

require __DIR__ . "/../View/login.php";
