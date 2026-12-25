<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
postOnly();
require_once __DIR__ . "/../Model/Budget.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
$month = textInput($_POST, "Month");
if (!validMonth($month)) { $month = date("Y-m"); }

if (deleteBudget($id, $_SESSION["LoggedInId"])) {
    $_SESSION["BudgetMessage"] = "Budget deleted.";
} else {
    $_SESSION["BudgetMessage"] = "Delete failed.";
}
header("Location: ../View/budget.php?month=" . urlencode($month));
exit;
