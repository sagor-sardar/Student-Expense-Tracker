<?php

require_once __DIR__ . "/Database.php";


// 1. ADD OR UPDATE MONTHLY BUDGET

function saveBudget($userId, $category, $month, $amount) {

    global $conn;

    $budgetMonth = $month . "-01";

    $stmt = $conn->prepare(
        "INSERT INTO budgets
         (user_id, category, budget_month, budget_limit)
         VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
         budget_limit = VALUES(budget_limit)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "isss",
        $userId,
        $category,
        $budgetMonth,
        $amount
    );

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}


// 2. DELETE BUDGET

function deleteBudget($id, $userId) {

    global $conn;

    $stmt = $conn->prepare(
        "DELETE FROM budgets
         WHERE id = ? AND user_id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("ii", $id, $userId);

    $ok = $stmt->execute()
          && $stmt->affected_rows === 1;

    $stmt->close();

    return $ok;
}


// 3. GET MONTHLY BUDGETS

function getBudgets($userId, $month) {

    global $conn;

    $budgetMonth = $month . "-01";

    $stmt = $conn->prepare(
        "SELECT id, category,
                budget_limit AS amount
         FROM budgets
         WHERE user_id = ?
         AND budget_month = ?
         ORDER BY category"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param(
        "is",
        $userId,
        $budgetMonth
    );

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    if (!$result) {
        databaseError();
    }

    $budgets = [];

    while ($row = $result->fetch_assoc()) {

        $budgets[$row["category"]] = $row;

    }

    $stmt->close();

    return $budgets;
}


// 4. GET MONTHLY INCOME AND EXPENSE REPORT

function getMonthTotals($userId, $month) {

    global $conn;

    $startDate = $month . "-01";

    $endDate = date(
        "Y-m-t",
        strtotime($startDate)
    );

    $stmt = $conn->prepare(
        "SELECT LOWER(type) AS transaction_type,
                category,
                SUM(amount) AS total
         FROM transactions
         WHERE user_id = ?
         AND transaction_date BETWEEN ? AND ?
         GROUP BY LOWER(type), category"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param(
        "iss",
        $userId,
        $startDate,
        $endDate
    );

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    if (!$result) {
        databaseError();
    }

    $totals = [
        "income" => [],
        "expense" => []
    ];

    while ($row = $result->fetch_assoc()) {

        $totals[$row["transaction_type"]]
               [$row["category"]] =
               (float) $row["total"];

    }

    $stmt->close();

    return $totals;
}