<?php
require_once __DIR__ . "/../auth.php";
$name = $name ?? "";
$email = $email ?? "";
$gender = $gender ?? "";
$department = $department ?? "";
$errors = $errors ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Student Expense Tracker</title>
    <link rel="stylesheet" href="../assets/register.css">
</head>
<body>
    <header class="topbar">

    <a class="brand" href="../index.php">
        💳 Student Expense Tracker
    </a>

    <nav>

        <a href="../index.php">Home</a>

        <a href="../View/dashboard.php">Dashboard</a>

        <a href="../View/transactions.php">Transactions</a>

        <a href="../View/budget.php">Budget</a>

        <a href="../View/report.php">Report</a>

        <a href="../View/login.php">Login</a>

        <a class="nav-active"
           href="../View/register.php">
            Register
        </a>

    </nav>

</header>

    <main class="auth-page">
        <section class="auth-shell register-shell">
            <div class="form-panel">
                <div class="form-heading">
                    <div class="user-icon">👤+</div>
                    <h1>Create Account</h1>
                    <p>Join and start tracking your expenses</p>
                </div>

                <form id="registerForm" action="../Controller/validate.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" autocomplete="name" placeholder="Enter your full name" required>

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="254" autocomplete="email" placeholder="Enter your email" required aria-describedby="emailMessage">
                    <p id="emailMessage" class="message" aria-live="polite"></p>

                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="At least 8 characters, uppercase and lowercase" required>
                    </div>

                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" maxlength="72" autocomplete="new-password" required>

                    <div class="show-row">
                        <input type="checkbox" id="showBoth">
                        <label for="showBoth">Show Password</label>
                    </div>

                    <label>Gender</label>
                    <div class="choice-row">
                        <label><input type="radio" name="gender" value="Male" <?= $gender === "Male" ? "checked" : "" ?>> Male</label>
                        <label><input type="radio" name="gender" value="Female" <?= $gender === "Female" ? "checked" : "" ?>> Female</label>
                        <label><input type="radio" name="gender" value="Other" <?= $gender === "Other" ? "checked" : "" ?>> Other</label>
                    </div>

                    <label for="department">Department</label>
                    <select id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="CSE" <?= $department === "CSE" ? "selected" : "" ?>>CSE</option>
                        <option value="EEE" <?= $department === "EEE" ? "selected" : "" ?>>EEE</option>
                        <option value="BBA" <?= $department === "BBA" ? "selected" : "" ?>>BBA</option>
                        <option value="English" <?= $department === "English" ? "selected" : "" ?>>English</option>
                    </select>

                    <div id="message" class="message" role="alert">
                        <?php foreach ($errors as $error) { ?>
                            <p><?= e($error) ?></p>
                        <?php } ?>
                    </div>
                    <button type="submit" class="submit-btn">Create Account</button>
                </form>

                <p class="switch-text">Already have an account? <a href="../View/login.php">Login</a></p>
            </div>

            <div class="register-art">
                <div class="art-circle circle-a"></div>
                <div class="art-circle circle-b"></div>
                <div class="art-circle circle-c"></div>
                <div class="art-content">
                    <h2>Start Your<br>Financial Journey</h2>
                    <p>Create your account and keep your student expenses organized in one place.</p>
                    <div class="feature-pill">✓ Simple expense tracking</div>
                    <div class="feature-pill">✓ Monthly budget overview</div>
                    <div class="feature-pill">✓ Easy transaction records</div>
                </div>
            </div>
        </section>
    </main>
    <script src="../assets/register.js"></script>
</body>
</html>
