<?php
require_once __DIR__ . "/Database.php";

function dashboardError() {
    http_response_code(500);
    die("Dashboard data could not be loaded.");
}

// 1. GET TOTAL INCOME

function getTotalIncome($userId) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(amount), 0) AS total_income
         FROM transactions
         WHERE user_id = ? AND type = 'Income'"
    );

    if (!$stmt) {
        dashboardError();
    }

    $stmt->bind_param("i", $userId);

    if (!$stmt->execute()) {
        dashboardError();
    }

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total_income"];
}

// 2. GET TOTAL EXPENSE

function getTotalExpense($userId) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(amount), 0) AS total_expense
         FROM transactions
         WHERE user_id = ? AND type = 'Expense'"
    );

    if (!$stmt) {
        dashboardError();
    }

    $stmt->bind_param("i", $userId);

    if (!$stmt->execute()) {
        dashboardError();
    }

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total_expense"];
}

// 3. GET RECENT TRANSACTIONS

function getRecentTransactions($userId) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT id, type, amount, category,
                transaction_date, description, payment_method
         FROM transactions
         WHERE user_id = ?
         ORDER BY transaction_date DESC, id DESC
         LIMIT 5"
    );

    if (!$stmt) {
        dashboardError();
    }

    $stmt->bind_param("i", $userId);

    if (!$stmt->execute()) {
        dashboardError();
    }

    $result = $stmt->get_result();

    $stmt->close();

    return $result;
}

// 4. GET MONTHLY BUDGET

function getMonthlyBudget($userId) {

    global $conn;

    $month = date("Y-m-01");

    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(budget_limit), 0) AS total_budget
         FROM budgets
         WHERE user_id = ? AND budget_month = ?"
    );

    if (!$stmt) {
        dashboardError();
    }

    $stmt->bind_param("is", $userId, $month);

    if (!$stmt->execute()) {
        dashboardError();
    }

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total_budget"];
}

// 5. GET MONTHLY EXPENSE

function getMonthlyExpense($userId) {

    global $conn;

    $startDate = date("Y-m-01");
    $endDate = date("Y-m-t");

    $stmt = $conn->prepare(
        "SELECT COALESCE(SUM(amount), 0) AS monthly_expense
         FROM transactions
         WHERE user_id = ?
         AND type = 'Expense'
         AND transaction_date BETWEEN ? AND ?"
    );

    if (!$stmt) {
        dashboardError();
    }

    $stmt->bind_param("iss", $userId, $startDate, $endDate);

    if (!$stmt->execute()) {
        dashboardError();
    }

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["monthly_expense"];
}

// 6. SEARCH TRANSACTIONS

function searchTransactions($userId, $search) {

    global $conn;

    $keyword = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT id, type, amount, category,
                transaction_date, description, payment_method
         FROM transactions
         WHERE user_id = ?
         AND (
             category LIKE ?
             OR description LIKE ?
             OR type LIKE ?
         )
         ORDER BY transaction_date DESC, id DESC
         LIMIT 50"
    );

    if (!$stmt) {
        dashboardError();
    }

    $stmt->bind_param(
        "isss",
        $userId,
        $keyword,
        $keyword,
        $keyword
    );

    if (!$stmt->execute()) {
        dashboardError();
    }

    $result = $stmt->get_result();

    $stmt->close();

    return $result;
}
// 7. ADD EXPENSE

function addExpense($userId, $amount, $category,
                    $expenseDate, $description, $paymentMethod) {

    global $conn;

    $type = "Expense";

    $stmt = $conn->prepare(
        "INSERT INTO transactions
        (user_id, type, amount, category,
         transaction_date, description, payment_method)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "issssss",
        $userId,
        $type,
        $amount,
        $category,
        $expenseDate,
        $description,
        $paymentMethod
    );

    $result = $stmt->execute();

    $stmt->close();

    return $result;
}

// 8. UPDATE EXPENSE

function updateExpense($id, $userId, $amount,
                       $category, $expenseDate,
                       $description, $paymentMethod) {

    global $conn;

    $stmt = $conn->prepare(
        "UPDATE transactions
         SET amount = ?,
             category = ?,
             transaction_date = ?,
             description = ?,
             payment_method = ?
         WHERE id = ? AND user_id = ?
         AND type = 'Expense'"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "sssssii",
        $amount,
        $category,
        $expenseDate,
        $description,
        $paymentMethod,
        $id,
        $userId
    );

    $result = $stmt->execute();

    $stmt->close();

    return $result;
}

// 9. DELETE EXPENSE

function deleteExpense($id, $userId) {

    global $conn;

    $stmt = $conn->prepare(
        "DELETE FROM transactions
         WHERE id = ? AND user_id = ?
         AND type = 'Expense'"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("ii", $id, $userId);

    $result = $stmt->execute()
              && $stmt->affected_rows === 1;

    $stmt->close();

    return $result;
}