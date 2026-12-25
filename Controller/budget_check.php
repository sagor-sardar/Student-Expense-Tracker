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

require_once __DIR__ . "/../Model/Budget.php";
$category = textInput($_GET, "category");
$date = textInput($_GET, "date");
if (!in_array($category, categories("expense"), true) || !validDate($date)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}

$month = substr($date, 0, 7);
$budgets = getBudgets($_SESSION["LoggedInId"], $month);
if (!isset($budgets[$category])) {
    echo json_encode(["hasBudget" => false]);
    exit;
}
$totals = getMonthTotals($_SESSION["LoggedInId"], $month);
$remaining = $budgets[$category]["amount"] - ($totals["expense"][$category] ?? 0);
echo json_encode(["hasBudget" => true, "remaining" => round($remaining, 2)]);
