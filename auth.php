<?php

// 1. SESSION CONFIGURATION

session_name("StudentExpenseTrackerSession");

session_set_cookie_params([
    "path" => "/StudentExpenseTracker/",
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

date_default_timezone_set("Asia/Dhaka");


// 2. GENERATE CSRF TOKEN

function csrfToken() {

    if (!isset($_SESSION["CsrfToken"])) {

        $_SESSION["CsrfToken"] =
            bin2hex(random_bytes(32));

    }

    return $_SESSION["CsrfToken"];
}


// 3. VERIFY CSRF TOKEN

function checkCsrf() {

    $token = $_POST["csrf"] ?? "";

    if (!is_string($token) ||
        !hash_equals(csrfToken(), $token)) {

        http_response_code(403);

        die("Invalid form request. Reload the page and try again.");
    }
}


// 4. LOGIN AUTHENTICATION

function requireLogin() {

    if (!isset($_SESSION["LoggedInId"])) {

        header("Location: ../View/login.php");
        exit;
    }

    header("Cache-Control: no-store");
}


// 5. ADMIN AUTHORIZATION

function requireAdmin() {

    requireLogin();

    if (($_SESSION["Role"] ?? "") !== "admin") {

        http_response_code(403);

        die("Access denied.");
    }
}


// 6. STUDENT AUTHORIZATION

function requireStudent() {

    requireLogin();

    if (!in_array(
        $_SESSION["Role"] ?? "",
        ["student", "admin"],
        true
    )) {

        http_response_code(403);

        die("Access denied.");
    }
}


// 7. POST REQUEST VALIDATION

function postOnly() {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        http_response_code(405);

        exit("POST required.");
    }

    checkCsrf();
}


// 8. INPUT PROCESSING

function textInput($source, $key) {

    $value = $source[$key] ?? "";

    return is_string($value) ? trim($value) : "";
}


// 9. XSS PROTECTION FOR HTML OUTPUT

function e($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}


// 10. INCOME AND EXPENSE CATEGORIES

function categories($type) {

    if ($type === "income") {

        return [
            "Allowance",
            "Salary",
            "Scholarship",
            "Tutoring",
            "Other Income"
        ];
    }

    if ($type === "expense") {

        return [
            "Food",
            "Transport",
            "Books",
            "Rent",
            "Tuition",
            "Entertainment",
            "Travel",
            "Shopping",
            "Education",
            "Medical",
            "Other",
            "Others"
        ];
    }

    return [];
}


// 11. AMOUNT VALIDATION

function validAmount($amount) {

    return preg_match(
        "/^[0-9]{1,8}(\.[0-9]{1,2})?$/D",
        $amount
    ) === 1 && $amount > 0;
}


// 12. DATE VALIDATION

function validDate($date) {

    if (!preg_match(
        "/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D",
        $date,
        $m
    )) {

        return false;
    }

    return checkdate(
        (int) $m[2],
        (int) $m[3],
        (int) $m[1]
    );
}


// 13. MONTH VALIDATION

function validMonth($month) {

    return preg_match(
        "/^[0-9]{4}-(0[1-9]|1[0-2])$/D",
        $month
    ) === 1;
}


// 14. MONEY FORMATTING

function money($value) {

    return number_format((float) $value, 2);
}