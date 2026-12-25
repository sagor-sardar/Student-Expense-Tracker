<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
postOnly();
require_once __DIR__ . "/../Model/Transaction.php";

$type = textInput($_POST, "Type");
$category = textInput($_POST, "Category");
$amount = textInput($_POST, "Amount");
$date = textInput($_POST, "Date");
$note = textInput($_POST, "Note");
$errors = [];

if (categories($type) === []) {
    $errors["Type"] = "Select income or expense.";
} elseif (!in_array($category, categories($type), true)) {
    $errors["Category"] = "Select a category that matches the type.";
}
if (!validAmount($amount)) {
    $errors["Amount"] = "Enter an amount above 0 (up to 2 decimals).";
}
if (!validDate($date)) {
    $errors["Date"] = "Enter a valid date (YYYY-MM-DD).";
}
if (strlen($note) > 200) {
    $errors["Note"] = "Note is too long.";
}

if (empty($errors)) {
    if (addTransaction($_SESSION["LoggedInId"], $type, $category, $amount, $date, $note)) {
        $_SESSION["TransactionMessage"] = "Transaction added.";
        header("Location: ../View/transactions.php");
        exit;
    }
    $errors["Form"] = "Could not save the transaction.";
}

require __DIR__ . "/../View/transactions.php";
