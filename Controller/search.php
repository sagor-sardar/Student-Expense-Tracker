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

require_once __DIR__ . "/../Model/Dashboard.php";

$userId = $_SESSION["LoggedInId"];

// Search Input Validation
if (isset($_GET["search"]) && !is_string($_GET["search"])) {

    http_response_code(400);

    echo json_encode([
        "error" => "Invalid search input."
    ]);

    exit;
}

$search = textInput($_GET, "search");

if (mb_strlen($search, "UTF-8") > 50) {

    http_response_code(400);

    echo json_encode([
        "error" => "Search cannot exceed 50 characters."
    ]);

    exit;
}

$transactions = [];

if ($search !== "") {

    $result = searchTransactions($userId, $search);

} else {

    $result = getRecentTransactions($userId);

}

while ($row = $result->fetch_assoc()) {

    $transactions[] = [

        "id" => $row["id"],

        "type" => $row["type"],

        "category" => $row["category"],

        "description" => $row["description"],

        "amount" => $row["amount"],

        "transaction_date" => $row["transaction_date"],

        "payment_method" => $row["payment_method"]

    ];

}

echo json_encode($transactions);