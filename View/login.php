<?php
require_once __DIR__ . "/../auth.php";
if (isset($_SESSION["LoggedInId"])) {
    header("Location: ../View/dashboard.php");
    exit;
}
$loginError = $loginError ?? "";
$email = $email ?? textInput($_COOKIE, "RememberedEmail");
$remember = $loginError === ""
    ? $email !== "" : isset($_POST["remember"]);
$registrationMessage = $_SESSION["registrationMessage"] ?? "";
unset($_SESSION["registrationMessage"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Expense Tracker</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>
    <header class="topbar">

    <a class="brand" href="../index.php">
        💳 Student Expense Tracker
    </a>

    <nav>

        <a href="../index.php">Home</a>

        <a class="nav-active"
           href="../View/login.php">
            Login
        </a>

        <a href="../View/register.php">
            Register
        </a>

    </nav>

</header>

    <main class="auth-page">
        <section class="auth-shell login-shell">
            <div class="color-panel">
                <div class="shape shape-one"></div>
                <div class="shape shape-two"></div>
                <div class="shape shape-three"></div>
                <div class="panel-content">
                    <div class="panel-logo">💳</div>
                    <h2>Manage Your Money<br>With Confidence</h2>
                    <p>Track your income, control expenses and stay within your budget.</p>
                    <div class="mini-stats">
                        <div><strong>Track</strong><span>Daily expenses</span></div>
                        <div><strong>Plan</strong><span>Monthly budget</span></div>
                    </div>
                </div>
            </div>

            <div class="form-panel">
                <div class="form-heading">
                    <div class="user-icon">👤</div>
                    <h1>Welcome Back</h1>
                    <p>Login to your Student Expense Tracker</p>
                </div>

                <form id="loginForm" action="../Controller/loginValidation.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <span>✉</span>
                        <input type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="254" autocomplete="username" required placeholder="Enter your email">
                    </div>

                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span>🔒</span>
                        <input type="password" id="password" name="password" maxlength="72" autocomplete="current-password" required placeholder="Enter your password">
                        <button type="button" class="eye-btn" id="togglePassword" aria-label="Show password" title="Show password">
                            <svg class="eye-icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>

                    <div class="form-options">
                        <label class="check-label"><input type="checkbox" id="remember" name="remember" value="yes" <?= $remember ? "checked" : "" ?>> Remember my email</label>

                    </div>

                    <p id="message" class="message" role="status"><?php
                        if ($loginError !== "") {
                            echo e($loginError);
                        } else {
                            echo e($registrationMessage);
                        }
                    ?></p>
                    <button type="submit" class="submit-btn">Login</button>
                </form>

                <p class="switch-text">Don't have an account? <a href="../View/register.php">Create Account</a></p>
                <p class="demo-note">New here? Register first to create an account.</p>
            </div>
        </section>
    </main>
    <script src="../assets/login.js"></script>
</body>
</html>
