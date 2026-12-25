<?php

require_once __DIR__ . "/Database.php";


// 1. ADD TRANSACTION

function addTransaction($userId, $type, $category,
                        $amount, $date, $note) {

    global $conn;

    $type = ucfirst(strtolower($type));

    $stmt = $conn->prepare(
        "INSERT INTO transactions
        (user_id, type, category, amount,
         transaction_date, description)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "isssss",
        $userId,
        $type,
        $category,
        $amount,
        $date,
        $note
    );

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}


// 2. GET ALL TRANSACTIONS AND SEARCH

function getTransactions($userId, $search = "") {

    global $conn;

    $pattern = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT id, LOWER(type) AS type,
                category, amount,
                transaction_date AS trans_date,
                COALESCE(description, '') AS note
         FROM transactions
         WHERE user_id = ?
         AND (category LIKE ?
         OR description LIKE ?)
         ORDER BY transaction_date DESC, id DESC"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param(
        "iss",
        $userId,
        $pattern,
        $pattern
    );

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    if (!$result) {
        databaseError();
    }

    $stmt->close();

    return $result;
}


// 3. GET SINGLE TRANSACTION

function getTransaction($id, $userId) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT id, LOWER(type) AS type,
                category, amount,
                transaction_date AS trans_date,
                COALESCE(description, '') AS note
         FROM transactions
         WHERE id = ? AND user_id = ?"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("ii", $id, $userId);

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    if (!$result) {
        databaseError();
    }

    $transaction = $result->fetch_assoc();

    $stmt->close();

    return $transaction;
}


// 4. UPDATE TRANSACTION

function updateTransaction($id, $userId, $type,
                           $category, $amount,
                           $date, $note) {

    global $conn;

    $type = ucfirst(strtolower($type));

    $stmt = $conn->prepare(
        "UPDATE transactions
         SET type = ?,
             category = ?,
             amount = ?,
             transaction_date = ?,
             description = ?
         WHERE id = ? AND user_id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "sssssii",
        $type,
        $category,
        $amount,
        $date,
        $note,
        $id,
        $userId
    );

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}


// 5. DELETE TRANSACTION

function deleteTransaction($id, $userId) {

    global $conn;

    $stmt = $conn->prepare(
        "DELETE FROM transactions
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