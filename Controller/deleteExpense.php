<?php

require_once __DIR__ . "/../auth.php";

requireLogin();
postOnly();

require_once __DIR__ . "/../Model/Dashboard.php";

$id = filter_var(
    $_POST["id"] ?? 0,
    FILTER_VALIDATE_INT
);

$userId = $_SESSION["LoggedInId"];

if (!$id || $id <= 0) {
    die("Invalid transaction ID.");
}

if (deleteExpense($id, $userId)) {

    $_SESSION["DashboardMessage"] =
        "Expense deleted successfully.";

} else {

    $_SESSION["DashboardMessage"] =
        "Delete failed.";
}

header("Location: ../View/dashboard.php", true, 303);
exit;