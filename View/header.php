<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Student Expense Tracker</title>

    <link rel="stylesheet"
          href="../assets/style.css">

    <script src="../assets/validation.js" defer></script>

</head>

<body>

<nav>

    <a href="../index.php">Home</a>

    <?php if (isset($_SESSION["LoggedInId"])) { ?>

        <a href="../View/dashboard.php">
            Dashboard
        </a>

        <?php if (in_array(
            $_SESSION["Role"] ?? "",
            ["student", "admin"],
            true
        )) { ?>

            <a href="../View/transactions.php">
                Transactions
            </a>

            <a href="../View/budget.php">
                Budget
            </a>

            <a href="../View/report.php">
                Report
            </a>

        <?php } ?>

        <form action="../Controller/logout.php"
              method="post">

            <input type="hidden"
                   name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <button type="submit">
                Logout
            </button>

        </form>

    <?php } else { ?>

        <a href="../View/login.php">
            Login
        </a>

        <a href="../View/register.php">
            Registration
        </a>

    <?php } ?>

</nav>

<main>