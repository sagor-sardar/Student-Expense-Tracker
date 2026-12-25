<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"]) ||
    !in_array(
        $_SESSION["Role"] ?? "",
        ["student", "admin"],
        true
    )) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

require_once __DIR__ . "/../Model/Transaction.php";
$search = textInput($_GET, "search");
$transactions = [];
if ($search !== "") {
    $result = getTransactions($_SESSION["LoggedInId"], $search);
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
}
echo json_encode($transactions);
