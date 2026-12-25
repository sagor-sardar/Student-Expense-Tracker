<?php

require_once __DIR__ . "/../auth.php";

requireLogin();
postOnly();

require_once __DIR__ . "/../Model/Dashboard.php";

$userId = $_SESSION["LoggedInId"];

$amount = textInput($_POST, "Amount");
$category = textInput($_POST, "Category");
$paymentMethod = textInput($_POST, "PaymentMethod");
$expenseDate = textInput($_POST, "ExpenseDate");
$description = textInput($_POST, "Description");

$errors = [];

// Amount Validation

if (!validAmount($amount)) {

    $errors["Amount"] = "Enter a valid amount.";

}

// Category Validation

if (!in_array(
    $category,
    categories("expense"),
    true
)) {

    $errors["Category"] = "Select a valid category.";
}

// Payment Method Validation

if (!in_array($paymentMethod, [
    "Cash",
    "bKash",
    "Nagad",
    "Card",
    "Bank"
], true)) {

    $errors["PaymentMethod"] = "Select a payment method.";
}

// Date Validation

if (!validDate($expenseDate)) {

    $errors["ExpenseDate"] = "Enter a valid date.";

}

// Description Validation

if (mb_strlen($description, "UTF-8") > 200) {

    $errors["Description"] = "Maximum 200 characters allowed.";
}

// Display Validation Result

if (!empty($errors)) {

    foreach ($errors as $error) {

        echo e($error) . "<br>";
    }

    exit;
}

// ADD OR UPDATE EXPENSE

$action = $_POST["action"] ?? "add";

if ($action === "edit") {

    $id = filter_var(
        $_POST["id"] ?? 0,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id <= 0) {
        die("Invalid transaction ID.");
    }

    $saved = updateExpense(
        $id,
        $userId,
        $amount,
        $category,
        $expenseDate,
        $description,
        $paymentMethod
    );

    $message = "Expense updated successfully.";

} elseif ($action === "add") {

    $saved = addExpense(
        $userId,
        $amount,
        $category,
        $expenseDate,
        $description,
        $paymentMethod
    );

    $message = "Expense added successfully.";

} else {

    die("Invalid action.");
}

if ($saved) {

    $_SESSION["DashboardMessage"] = $message;

} else {

    $_SESSION["DashboardMessage"] =
        "Could not save expense.";
}

header("Location: ../View/dashboard.php", true, 303);
exit;