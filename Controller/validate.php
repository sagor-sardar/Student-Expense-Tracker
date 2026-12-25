<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$name = textInput($_POST, "name");
$email = strtolower(textInput($_POST, "email"));
$gender = textInput($_POST, "gender");
$department = textInput($_POST, "department");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";

$errors = [];

if ($name === "" || mb_strlen($name, "UTF-8") > 100) {
    $errors[] = "Name is required and can be up to 100 characters.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    $errors[] = "Enter a valid email address.";
}
if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 ||
    strpos($password, "\0") !== false || !preg_match("/[A-Z]/", $password) ||
    !preg_match("/[a-z]/", $password)) {
    $errors[] = "Use 8 to 72 password bytes with uppercase and lowercase letters.";
} elseif ($password !== $confirmPassword) {
    $errors[] = "Passwords do not match.";
}
if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Select a gender.";
}
if (!in_array($department, ["CSE", "EEE", "BBA", "English"], true)) {
    $errors[] = "Select a department.";
}

if (empty($errors)) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $saved = saveUser($conn, $name, $email, $passwordHash, $gender, $department);

    if ($saved === true) {
        $_SESSION["registrationMessage"] = "Account created. You can now log in.";
        header("Location: ../View/login.php", true, 303);
        exit;
    }

    $errors[] = $saved === "duplicate"
        ? "This email is already registered."
        : "Could not create the account. Please try again.";
}

require __DIR__ . "/../View/register.php";
