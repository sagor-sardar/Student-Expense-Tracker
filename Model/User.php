<?php
require_once __DIR__ . "/Database.php";

function findUserByEmail($conn, $email) {
    $stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ?");
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }

    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : false;
    $stmt->close();
    return $user;
}

function saveUser($conn, $name, $email, $passwordHash, $gender, $department) {
    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password_hash, gender, department) VALUES (?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("sssss", $name, $email, $passwordHash, $gender, $department);
    $saved = $stmt->execute();
    $duplicate = $stmt->errno === 1062;
    $stmt->close();

    if ($duplicate) {
        return "duplicate";
    }

    return $saved;
}
