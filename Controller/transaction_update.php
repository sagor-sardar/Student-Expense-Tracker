<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
postOnly();
require_once __DIR__ . "/../Model/Transaction.php";

$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getTransaction($id, $_SESSION["LoggedInId"])) { die("Transaction not found."); }

$type = textInput($_POST, "Type");
$category = textInput($_POST, "Category");
$amount = textInput($_POST, "Amount");
$date = textInput($_POST, "Date");
$note = textInput($_POST, "Note");

if (!in_array($category, categories($type), true) || !validAmount($amount) ||
    !validDate($date) || strlen($note) > 200) {
    $message = "Check the type, category, amount, date and note.";
} elseif (updateTransaction($id, $_SESSION["LoggedInId"], $type, $category,
    $amount, $date, $note)) {
    $_SESSION["TransactionMessage"] = "Transaction updated.";
    header("Location: ../View/transactions.php");
    exit;
} else {
    $message = "Update failed.";
}

require __DIR__ . "/../View/transaction_edit.php";
