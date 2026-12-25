<?php

require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"])) {

    http_response_code(403);

    echo json_encode([
        "error" => "Access denied."
    ]);

    exit;
}

require_once __DIR__ . "/dashboardController.php";

$data = [
    "totalIncome" => $totalIncome,
    "totalExpense" => $totalExpense,
    "currentBalance" => $currentBalance,
    "monthlyBudget" => $monthlyBudget,
    "monthlyExpense" => $monthlyExpense,
    "remainingBudget" => $remainingBudget
];

echo json_encode($data);