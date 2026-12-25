<?php

require_once __DIR__ . "/auth.php";

$isLoggedIn = isset($_SESSION["LoggedInId"]);

$adminLoginError = $_SESSION["AdminLoginError"] ?? "";

$adminEmail = $_SESSION["AdminEmail"] ?? "";

unset($_SESSION["AdminLoginError"]);

unset($_SESSION["AdminEmail"]);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Expense Tracker | Home</title>

    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>

    <!-- HEADER -->
    <header class="home-header">
        <a href="index.php" class="home-brand">
            <div class="home-logo">💳</div>
            <div>
                <p>Student Expense Tracker</p>
                <small>Your money, your goals, your future.</small>
            </div>
        </a>

        <nav class="home-nav">
            <a href="index.php" class="nav-current">Home</a>
            <a href="View/dashboard.php">Dashboard</a>
            <a href="View/transactions.php">Transactions</a>
            <a href="View/budget.php">Budget</a>
            <a href="View/report.php">Report</a>
            <!-- <a href="View/login.php">Login</a>
            <a href="View/register.php">Register</a> -->
        </nav>

    <div class="home-auth">

         <?php if ($isLoggedIn) { ?>

            <span class="login-link">
                Welcome, <?= e($_SESSION["LoggedInName"]) ?>
            </span>

            <form action="Controller/logout.php" method="post">

                <input type="hidden" name="csrf"
                    value="<?= e(csrfToken()) ?>">

                <button type="submit" class="register-button">
                    Logout
                </button>

            </form>

        <?php } else { ?>

            <a href="View/login.php" class="login-link">
                Login
            </a>

            <a href="View/register.php" class="register-button">
                Create Account →
            </a>

        <?php } ?>

    </div>

        <?php if (!$isLoggedIn) { ?>

    <div class="admin-login-area">
        <button id="adminLoginBtn" class="admin-login-btn">
            Admin Login
        </button>
    </div>

<?php } ?>
    </header>

    <!-- HERO SECTION -->
    <main>
        <section class="hero">
            <div class="hero-content">

                <p class="hero-label">WELCOME TO STUDENT EXPENSE TRACKER</p>

                <h1>
                    Manage Your Money.<br>
                    <span>Build Better Habits.</span>
                </h1>

                <p class="hero-description">
                    Take control of your finances with a simple and organized
                    expense tracking system. Student Expense Tracker helps
                    students track their income, manage daily expenses, and
                    plan monthly budgets more effectively.
                </p>

                <div class="hero-points">
                    <p>✓ Easy to Use</p>
                    <p>✓ Track Income & Expenses</p>
                    <p>✓ Plan Budget</p>
                    <p>✓ Stay Organized</p>
                </div>

                <div class="hero-buttons">

    <?php if (!$isLoggedIn) { ?>

        <a href="View/register.php" class="primary-button">
            Get Started →
        </a>

    <?php } ?>

    <a href="View/dashboard.php" class="secondary-button">
        📊 Open My Dashboard →
    </a>

</div>

<?php if (!$isLoggedIn) { ?>

    <p class="hero-description">
        Already have an account?
        <a href="View/login.php"><b>Login here</b></a>
    </p>

<?php } ?>

            </div>

            <!-- FINANCE PREVIEW CARD -->
            <div class="hero-visual">

                <div class="visual-decoration decoration-one"></div>
                <div class="visual-decoration decoration-two"></div>

                <div class="finance-card">

                    <div class="finance-card-header">
                        <div>
                            <p class="small-label">YOUR FINANCIAL OVERVIEW</p>
                            <h3>Smart Money Management</h3>
                        </div>
                        <div class="finance-icon">💰</div>
                    </div>

                    <div class="balance-box">
                        <p class="small-label">Current Balance</p>
                        <h2 id="balanceAmount">—</h2>
                        <p class="balance-note">✓ Keep building good habits</p>
                    </div>

                    <div class="finance-summary">

                        <div class="mini-card income-mini">
                            <p>💵 Total Income</p>
                            <h3 id="incomeAmount">—</h3>
                        </div>

                        <div class="mini-card expense-mini">
                            <p>🧾 Total Expenses</p>
                            <h3 id="expenseAmount">—</h3>
                        </div>

                    </div>

                    <div class="budget-preview">

                        <div class="budget-heading">

                            <span>Monthly Budget</span>

                            <b id="budgetPercentage">—</b>

                        </div>

                        <div class="budget-bar">

                            <div id="budgetFill"
                                class="budget-bar-fill"
                                style="width: 0%;">
                            </div>

                        </div>

                        <p id="budgetText" class="small-label">
                            —
                        </p>

                    </div>

                    <div class="finance-footer">
                        📈 Track your spending. Plan your future.
                    </div>

                </div>
            </div>
        </section>

        <!-- HIGHLIGHTS -->
        <section class="highlights">

            <div class="highlight-item">
                <div class="highlight-icon">💵</div>
                <div>
                    <h3>Track Income</h3>
                    <p>Manage your earnings</p>
                </div>
            </div>

            <div class="highlight-item">
                <div class="highlight-icon">🧾</div>
                <div>
                    <h3>Manage Expenses</h3>
                    <p>Organize daily spending</p>
                </div
             </div>

            <div class="highlight-item">
                <div class="highlight-icon">🎯</div>
                <div>
                    <h3>Plan Your Budget</h3>
                    <p>Reach your financial goals</p>
                </div>
            </div>

        </section>

        <!-- FEATURES SECTION -->
        <section class="features-section" id="features">

            <div class="section-heading">
                <p class="section-label">OUR FEATURES</p>
                <h2>Everything You Need in One Place</h2>
                <p>
                    Organize your finances with useful tools
                    designed especially for students.
                </p>
            </div>

            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon icon-green">💵</div>
                    <h3>Track Income</h3>
                    <p>
                        Record your allowance, scholarship,
                        part-time earnings, and other income.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-purple">🧾</div>
                    <h3>Manage Expenses</h3>
                    <p>
                        Record daily spending and organize
                        expenses by different categories.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-red">🎯</div>
                    <h3>Plan Your Budget</h3>
                    <p>
                        Set a monthly spending limit and
                        keep track of your budget.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-blue">📋</div>
                    <h3>Transaction History</h3>
                    <p>
                        View previous income and expense
                        records whenever you need them.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-orange">📊</div>
                    <h3>Expense Reports</h3>
                    <p>
                        Review spending summaries and
                        understand where your money goes.
                    </p>
                </div>

                 <div class="feature-card">
                    <div class="feature-icon icon-yellow">🔔</div>
                    <h3>Bill Reminders</h3>
                    <p>
                        Keep track of upcoming payments
                        and important bills.
                    </p>
                </div>

            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section class="steps-section" id="how-it-works">

            <div class="section-heading">
                <p class="section-label">SIMPLE PROCESS</p>
                <h2>How It Works</h2>
                <p>
                    Start managing your money in three simple steps.
                </p>
            </div>

            <div class="steps-grid">

                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>Add Transactions</h3>
                    <p>
                        Record your income and daily expenses
                        to maintain an organized financial history.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>Set Your Budget</h3>
                    <p>
                        Decide how much money you want to spend
                        and plan your monthly expenses.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>Check Your Progress</h3>
                    <p>
                        Review your transactions and summaries
                        to improve your spending habits.
                    </p>
                </div>

            </div>
        </section>

        <!-- CALL TO ACTION -->
<section class="cta-section">

    <div>

        <?php if (!$isLoggedIn) { ?>

            <p class="cta-label">START YOUR JOURNEY</p>

            <h2>Ready to Manage Your Money?</h2>

            <p>
                Start building better financial habits today.
                Take the first step towards smarter spending
                and a more organized financial future.
            </p>

            <a href="View/register.php" class="cta-button">
                Create Your Account →
            </a>

            <p>
                Already registered?
                <a href="View/login.php"><b>Login here</b></a>
            </p>

        <?php } else { ?>

            <p class="cta-label">WELCOME BACK</p>

            <h2>
                Welcome, <?= e($_SESSION["LoggedInName"]) ?>!
            </h2>

            <p>
                Track your expenses and manage your budget
                from your dashboard.
            </p>

            <a href="View/dashboard.php" class="cta-button">
                Go to Dashboard →
            </a>

        <?php } ?>

    </div>

</section>
    </main>

    <!-- FOOTER -->
    <footer class="home-footer">

        <div class="footer-main">

            <div>
                <div class="footer-brand">
                    <div class="home-logo">💳</div>
                    Student Expense Tracker
                </div>

                <p class="footer-description">
                    Helping students manage money smarter,
                    organize expenses, and build better
                    financial habits for the future.
                </p>
            </div>

            <div class="footer-links">
                <h3>Quick Links</h3>
                <p><a href="index.php">Home</a></p>
                <p><a href="View/dashboard.php">Dashboard</a></p>
                <p><a href="#features">Features</a></p>
                <p><a href="#how-it-works">How It Works</a></p>
            </div>

            <div class="footer-links">

    <h3>Your Account</h3>

    <?php if ($isLoggedIn) { ?>

        <p>
            Welcome, <?= e($_SESSION["LoggedInName"]) ?>
        </p>

        <p>
            <a href="View/dashboard.php">Dashboard</a>
        </p>

    <?php } else { ?>

        <p>
            <a href="View/login.php">Login</a>
        </p>

        <p>
            <a href="View/register.php">Create Account</a>
        </p>

    <?php } ?>

    <p>Student Finance Management</p>

</div>

        </div>

        <div class="footer-bottom">
            <p id="footerYear">
                Copyright &copy; 2026 Student Expense Tracker.
                All rights reserved.
            </p>
            <p>Made for smarter student finances 💙</p>
        </div>

    </footer>
    <!-- ADMIN LOGIN MODAL -->

<div class="admin-login-modal"
     id="adminLoginModal"
     style="display: <?= $adminLoginError !== '' ? 'flex' : 'none' ?>;">

    <div class="admin-login-box">

        <div class="close-admin-login" id="closeAdminLogin">&times;</div>

        <h2>Admin Login</h2>
        <p>Login to access the Admin Dashboard</p>

        <form id="adminLoginForm"
      action="Controller/adminLoginValidation.php"
      method="post"
      novalidate>
      <input type="hidden" name="loginType" value="admin">

    <input type="hidden" name="csrf"
           value="<?= e(csrfToken()) ?>">

            <label for="adminEmail">Email Address</label>
            <input
                type="email"
                id="adminEmail"
                name="email"
                placeholder="Enter admin email"
                required
            >

            <label for="adminPassword">Password</label>
            <input
                type="password"
                id="adminPassword"
                name="password"
                placeholder="Enter password"
                required
            >

            <p id="adminLoginError" role="alert">
    <?= e($adminLoginError) ?>
</p>

            <button type="submit">Login</button>

        </form>

    </div>
</div>

    <!-- JAVASCRIPT LINK -->
    <script src="assets/js/index.js?v=16"></script>

</body>
</html>



