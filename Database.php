<?php

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli(
    "127.0.0.1",
    "root",
    "",
    "student_expense_tracker",
    3307
);

if ($conn->connect_error) {

    http_response_code(500);
    die("Database connection failed.");

}

$conn->set_charset("utf8mb4");


// DATABASE ERROR HANDLING

function databaseError() {

    http_response_code(500);

    die("Database operation failed.");

}