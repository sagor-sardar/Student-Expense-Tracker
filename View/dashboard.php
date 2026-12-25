<?php

require_once __DIR__ . "/../Controller/dashboardController.php";

$theme = $_COOKIE["theme"] ?? "light";

if (!in_array($theme, ["light", "dark"], true)) {
    $theme = "light";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Expense Tracker | Dashboard</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=10">
</head>

<body class="<?= e($theme) ?>">

    <!-- HEADER -->
    <header class="topbar">

        <a href="dashboard.php" class="brand">
            <p class="brand-icon">💳</p>

            <p class="brand-name">
                <b>Student</b>
                <b>Expense Tracker</b>
            </p>
        </a>

        <form id="searchForm" class="search" action="#" method="get">
            <input
                id="searchInput"
                type="search"
                name="search"
                placeholder="Search transactions, categories...🔎"
            >
            <button type="submit">Search</button>
        </form>

        <!-- DARK AND LIGHT MODE -->

<form action="../Controller/theme.php" method="post">

    <input type="hidden"
           name="csrf"
           value="<?= e(csrfToken()) ?>">

    <button type="submit" class="theme-btn">

        <?= $theme === "dark"
            ? "☀️ Light Mode"
            : "🌙 Dark Mode" ?>

    </button>

</form>

        <a href="#" id="notification" class="notification" aria-label="Notifications">🔔</a>

        <div class="user-profile">
            <img src="../assets/images/Sagor.jpg" alt="Profile Picture">

            <div>
                <b><?= e($_SESSION["LoggedInName"]) ?></b>
                <p>
                    <?= e(ucfirst($_SESSION["Role"] ?? "student")) ?>
                </p>
            </div>
        </div>

    </header>


    <div class="layout">


        <!-- LEFT SIDEBAR -->
        <div class="sidebar">

            <p class="nav-heading">MENU</p>

            <nav>
                <a href="dashboard.php" class="nav-link active">
                    🏠 Dashboard
                </a>

                <a href="transactions.php" class="nav-link">
                   🔄 Transactions
                </a>

                <a href="transactions.php#transactionForm" class="nav-link">
                   ➕ Add Transaction
                </a>


                <a href="budget.php" class="nav-link">
                    🗓️ Budget
                </a>
                <a href="report.php" class="nav-link">
                    📊 Reports
                </a>

                <a href="../Login/login.html" class="nav-link">
                    📊 Login
                </a>

                <a href="../Register/register.html" class="nav-link">
                       Register
                </a>
            </nav>


            <div class="sidebar-bottom">

    <p class="nav-heading">ACCOUNT</p>

    <nav>

        <a href="../index.php" class="nav-link">
            🏠 Home
        </a>

        <form action="../Controller/logout.php" method="post">

            <input type="hidden" name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <button type="submit" class="nav-link logout-btn">
                🚪 Logout
            </button>

        </form>

    </nav>

</div>


            <div class="sidebar-tip">
                <p>💡</p>
                <b>Save smarter!</b>

                <p>
                    Small savings today can build a better tomorrow.
                </p>
            </div>

        </div>


        <!-- MAIN CONTENT -->
        <div class="main-content">


            <!-- WELCOME CARD -->
            <section class="welcome-card">

                <div class="welcome-text">

                    <p class="eyebrow">STUDENT FINANCE</p>

                    <h1>Welcome Back, <?= e($_SESSION["LoggedInName"]) ?>! 👋</h1>

                    <p>
                        Track your income and expenses, manage your budget,
                        and stay on top of your financial goals.
                    </p>

                    <p id="today" class="today">
                        📅 Today: October 25, 2026
                    </p>

                </div>

                <img
                    src="../assets/images/Shafiqur.jpeg"
                    alt="Student Picture"
                    class="welcome-image"
                >

            </section>


            <!-- FINANCIAL SUMMARY -->
            <section class="summary-grid">

                <div class="summary-card income">

                    <div class="card-top">
                        <p class="card-icon">↗</p>
                        <p class="card-label">Total Income</p>
                    </div>

                    <h2>৳ <?= number_format($totalIncome, 2) ?></h2>

                        <p class="positive">
                            Total income received
                        </p>

                </div>


                <div class="summary-card expenses">

                    <div class="card-top">
                        <p class="card-icon">↘</p>
                        <p class="card-label">Total Expenses</p>
                    </div>

                    <h2>৳ <?= number_format($totalExpense, 2) ?></h2>

                        <p class="negative">
                            Total amount spent
                        </p>

                </div>


                <div class="summary-card balance">

                    <div class="card-top">
                        <p class="card-icon">৳</p>
                        <p class="card-label">Current Balance</p>
                    </div>

                    <h2>৳ <?= number_format($currentBalance, 2) ?></h2>

                    <p class="muted">
                        Your available balance
                    </p>

                </div>

            </section>

            <!-- ADD EXPENSE FORM -->
             <?php if (isset($_SESSION["DashboardMessage"])) { ?>

    <p class="expense-message">

        <?= e($_SESSION["DashboardMessage"]) ?>

    </p>

    <?php unset($_SESSION["DashboardMessage"]); ?>

<?php } ?>

<section class="panel">

    <div class="panel-heading">

        <div>
            <h2>Add Expense</h2>
            <p>Record your daily expenses</p>
        </div>

    </div>

    <form id="expenseForm"
          action="../Controller/expenseValidation.php"
          method="post">

        <input type="hidden"
               name="csrf"
               value="<?= e(csrfToken()) ?>">

        <input type="hidden"
       name="id"
       id="expenseId"
       value="">

<input type="hidden"
       name="action"
       id="expenseAction"
       value="add">

        <div class="expense-form">

            <!-- Amount -->

            <div class="expense-group">

                <label for="amount">Amount (৳)</label>

                <input type="number"
                       id="amount"
                       name="Amount"
                       min="0.01"
                       step="0.01"
                       placeholder="Enter amount"
                       required>

            </div>

            <!-- Category -->

            <div class="expense-group">

                <label for="category">Category</label>

                <select id="category"
                    name="Category"
                        required>

                        <option value="">Select Category</option>

                        <?php foreach (categories("expense") as $option) { ?>

                            <option value="<?= e($option) ?>">
                                <?= e($option) ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- Payment Method -->

            <div class="expense-group">

                <label for="payment">Payment Method</label>

                <select id="payment"
                        name="PaymentMethod"
                        required>

                    <option value="">Select Payment</option>
                    <option value="Cash">Cash</option>
                    <option value="bKash">bKash</option>
                    <option value="Nagad">Nagad</option>
                    <option value="Card">Card</option>
                    <option value="Bank">Bank</option>

                </select>

            </div>

            <!-- Date -->

            <div class="expense-group">

                <label for="expenseDate">Date</label>

                <input type="date"
                       id="expenseDate"
                       name="ExpenseDate"
                       value="<?= date('Y-m-d') ?>"
                       required>

            </div>

            <!-- Description -->

            <div class="expense-group">

                <label for="description">Description</label>

                <input type="text"
                       id="description"
                       name="Description"
                       maxlength="200"
                       placeholder="Enter description">

            </div>

           <!-- Submit Button -->

<div class="expense-group">

    <button type="submit"
            id="expenseSubmit"
            class="expense-btn">

        + Add Expense

    </button>

    <button type="button"
            id="cancelEdit"
            class="cancel-btn"
            hidden>

        Cancel Edit

    </button>

</div>

        </div>

    </form>

</section>


            <!-- RECENT TRANSACTIONS -->
            <section class="panel">

                <div class="panel-heading">

                    <div>
                        <h2>Recent Transactions</h2>
                        <p>Your latest financial activity</p>
                    </div>

                    <a href="transactions.php" class="view-link">
                        View All →
                    </a>

                </div>


                <div class="table-wrapper">

                    <table id="transactionTable" class="data-table">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Action</th>
                            
                            </tr>
                        </thead>

                        <tbody id="transactionBody">

    <?php if ($recentTransactions->num_rows > 0) { ?>

        <?php while ($row = $recentTransactions->fetch_assoc()) { ?>

            <tr>

                <td>
                    <?= date("M d, Y", strtotime($row["transaction_date"])) ?>
                </td>

                <td>

                    <?php if ($row["type"] === "Income") { ?>

                        <b class="income-tag">● Income</b>

                    <?php } else { ?>

                        <b class="expense-tag">● Expense</b>

                    <?php } ?>

                </td>

                <td>
                    <?= e($row["category"]) ?>
                </td>

                <td>
                    <?= e($row["description"]) ?>
                </td>

                <?php if ($row["type"] === "Income") { ?>

                    <td class="amount-green">
                        +৳ <?= number_format($row["amount"], 2) ?>
                    </td>

                <?php } else { ?>

                    <td class="amount-red">

    -৳ <?= number_format($row["amount"], 2) ?>

</td>

<?php } ?>

<!-- EDIT AND DELETE BUTTON -->

<td class="expense-actions">

    <?php if ($row["type"] === "Expense") { ?>

        <button type="button"
                class="edit-btn"
                data-expense="<?= e(json_encode($row)) ?>">

            Edit

        </button>

        <form action="../Controller/deleteExpense.php"
              method="post"
              style="display:inline;"
              onsubmit="return confirm('Delete this expense?');">

            <input type="hidden"
                   name="csrf"
                   value="<?= e(csrfToken()) ?>">

            <input type="hidden"
                   name="id"
                   value="<?= (int) $row["id"] ?>">

            <button type="submit"
                    class="delete-btn">

                Delete

            </button>

        </form>

    <?php } ?>

</td>

</tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="6">
                No transactions found.
            </td>
        </tr>

    <?php } ?>

</tbody>

                    </table>

                </div>

            </section>

</div>

 


        <!-- RIGHT SIDEBAR -->
        <div class="right-sidebar">


            <!-- QUICK ACTIONS -->
            <section class="panel side-panel">

                <h2>⚡ Quick Actions</h2>

                <a href="transactions.php#transactionForm"
                   class="action-link primary-action">

                    <b>＋</b>
                    <p>Add New Transaction</p>

                </a>


                <a href="transactions.php" class="action-link">

                    <b>▤</b>
                    <p>View All Transactions</p>

                </a>


                <a href="budget.php#budgetForm" class="action-link">

                    <b>◎</b>
                    <p>Set Monthly Budget</p>

                </a>


                <a href="report.php" class="action-link">

                    <b>▥</b>
                    <p>View Reports</p>

                </a>

            </section>


            <!-- MONTHLY BUDGET -->
<section class="panel side-panel">

    <h2>🗓️ Monthly Budget</h2>

    <p class="muted">Total Budget</p>

    <h2 class="budget-amount">
        ৳ <?= number_format($monthlyBudget, 2) ?>
    </h2>

    <div class="budget-details">
        <p>Total Spent</p>
        <b>৳ <?= number_format($monthlyExpense, 2) ?></b>
    </div>

    <div class="progress-track">

        <div class="progress-fill"
             style="width: <?= $progressWidth ?>%;">
        </div>

    </div>

    <div class="budget-details">

        <p>Budget Used</p>

        <b>
            <?php if ($monthlyBudget > 0) { ?>

                <?= $budgetPercentage ?>%

            <?php } else { ?>

                No budget set

            <?php } ?>
        </b>

    </div>

    <?php if ($monthlyBudget > 0) { ?>

        <div class="budget-details">

            <?php if ($remainingBudget >= 0) { ?>

                <p>Remaining Budget</p>

                <b class="amount-green">
                    ৳ <?= number_format($remainingBudget, 2) ?>
                </b>

            <?php } else { ?>

                <p>Over Budget</p>

                <b class="amount-red">
                    ৳ <?= number_format(abs($remainingBudget), 2) ?>
                </b>

            <?php } ?>

        </div>

    <?php } ?>

    <a href="budget.php" class="view-link">
        View Budget →
    </a>

</section>

            <!-- UPCOMING REMINDERS -->
            <section class="panel side-panel">

                <h2>🔔 Upcoming Reminders</h2>


                <div class="reminder">

                    <p class="reminder-icon">📚</p>

                    <div>
                        <b>Tuition Fee</b>
                        <p>Due: October 25, 2026</p>
                        <b>৳ 5,000</b>
                    </div>

                </div>


                <div class="reminder">

                    <p class="reminder-icon">💡</p>

                    <div>
                        <b>Internet Bill</b>
                        <p>Due: October 28, 2026</p>
                        <b>৳ 850</b>
                    </div>

                </div>


                <a href="budget.php" class="view-link">
                    View All Reminders →
                </a>

            </section>


            <!-- QUICK TIPS -->
            <section class="panel side-panel tip-panel">

                <h2>💡 Quick Tips</h2>

                <p>
                    Try to keep your monthly expenses within your budget
                    to save more money!
                </p>

            </section>

        </div>

    </div>


    <!-- FOOTER -->
    <footer class="footer">
        © 2026 Student Expense Tracker. All rights reserved.
    </footer>
<script src="../assets/js/dashboard.js?v=14"></script>
</body>
</html>