<?php

require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Model/Dashboard.php";

// 1. Logged-in User ID
$userId = $_SESSION["LoggedInId"];

// 2. Total Income
$totalIncome = getTotalIncome($userId);

// 3. Total Expense
$totalExpense = getTotalExpense($userId);

// 4. Current Balance
$currentBalance = $totalIncome - $totalExpense;

// 5. Recent Transactions
$recentTransactions = getRecentTransactions($userId);

// 6. Monthly Budget
$monthlyBudget = getMonthlyBudget($userId);

// 7. Monthly Expense
$monthlyExpense = getMonthlyExpense($userId);

// 8. Remaining Budget
$remainingBudget = $monthlyBudget - $monthlyExpense;

// 9. Budget Percentage
$budgetPercentage = 0;

if ($monthlyBudget > 0) {
    $budgetPercentage = round(
        ($monthlyExpense / $monthlyBudget) * 100
    );
}

// 10. Budget Progress Bar
$progressWidth = min($budgetPercentage, 100);