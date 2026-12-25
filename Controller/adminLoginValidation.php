<?php

require_once __DIR__ . "/../auth.php";

postOnly();

require_once __DIR__ . "/../Model/User.php";

// 1. GET ADMIN INPUT

$email = strtolower(textInput($_POST, "email"));

$password = $_POST["password"] ?? "";

$user = null;

// 2. INPUT VALIDATION

if (filter_var($email, FILTER_VALIDATE_EMAIL) &&
    strlen($email) <= 254 &&
    is_string($password) &&
    strlen($password) <= 72 &&
    strpos($password, "\0") === false &&
    $password !== "") {

    $user = findUserByEmail($conn, $email);
}

// 3. DATABASE ERROR

if ($user === false) {

    $_SESSION["AdminLoginError"] =
        "Could not check your account.";

    header("Location: ../index.php");
    exit;
}

// 4. ADMIN AUTHENTICATION

if (!$user ||
    !password_verify($password, $user["password_hash"]) ||
    $user["role"] !== "admin") {

    $_SESSION["AdminLoginError"] =
        "Invalid admin email or password.";

    $_SESSION["AdminEmail"] = $email;

    header("Location: ../index.php");
    exit;
}

// 5. CREATE SESSION

session_regenerate_id(true);

$_SESSION["LoggedInId"] = (int) $user["id"];

$_SESSION["LoggedInName"] = $user["name"];

$_SESSION["Role"] = $user["role"];

unset($_SESSION["CsrfToken"]);

unset($_SESSION["AdminLoginError"]);

unset($_SESSION["AdminEmail"]);

// 6. REDIRECT TO DASHBOARD

header("Location: ../View/dashboard.php");
exit;