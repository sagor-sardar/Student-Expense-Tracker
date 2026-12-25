<?php
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

$email = $_GET["email"] ?? "";
if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    http_response_code(400);
    echo json_encode(["error" => "Enter a valid email address."]);
    exit;
}

require_once __DIR__ . "/../Model/User.php";
$user = findUserByEmail($conn, strtolower(trim($email)));

if ($user === false) {
    http_response_code(500);
    echo json_encode(["error" => "Could not check email."]);
    exit;
}

echo json_encode(["exists" => $user !== null]);
