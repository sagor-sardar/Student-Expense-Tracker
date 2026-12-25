<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
postOnly();
require_once __DIR__ . "/../Model/Transaction.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getTransaction($id, $_SESSION["LoggedInId"])) { die("Transaction not found."); }

if (deleteTransaction($id, $_SESSION["LoggedInId"])) {
    $_SESSION["TransactionMessage"] = "Transaction deleted.";
} else {
    $_SESSION["TransactionMessage"] = "Delete failed.";
}
header("Location: ../View/transactions.php");
exit;
