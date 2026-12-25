<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
postOnly();
require_once __DIR__ . "/../Model/Budget.php";

$category = textInput($_POST, "Category");
$month = textInput($_POST, "Month");
$amount = textInput($_POST, "Amount");
$errors = [];

if (!in_array($category, categories("expense"), true)) {
    $errors["Category"] = "Select a category.";
}
if (!validMonth($month)) {
    $errors["Month"] = "Enter a valid month (YYYY-MM).";
}
if (!validAmount($amount)) {
    $errors["Amount"] = "Enter an amount above 0 (up to 2 decimals).";
}

if (empty($errors)) {
    if (saveBudget($_SESSION["LoggedInId"], $category, $month, $amount)) {
        $_SESSION["BudgetMessage"] = "Budget saved.";
        header("Location: ../View/budget.php?month=" . urlencode($month));
        exit;
    }
    $errors["Form"] = "Could not save the budget.";
}

require __DIR__ . "/../View/budget.php";
