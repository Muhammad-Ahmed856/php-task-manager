<?php
// ============================================================
// login.php — Login Page
// ============================================================

require 'auth.php';
require 'db.php';

// Already logged in — go to task list
if (isLoggedIn()) {
    header("Location: tasks.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email == "" || $password == "") {
        $error = "Please enter both email and password.";
    } else {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Save user info to session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            header("Location: tasks.php");
            exit();
        } else {
            $error = "Incorrect email or password. Please try again.";
        }
    }
}

$pageTitle = "Login";
require 'header_layout.php';
?>


<!-- ============================================================
     LOGIN PAGE LAYOUT
     ============================================================ -->

<!-- Extra top spacing for the login page so the card sits nicely centered -->
<div style="margin-top: 30px;">
<div class="center-wrapper">
    <div class="center-card">

        <div class="card">

            <!-- Navy header bar with teal icon -->
            <div class="card-header card-header-navy">
                <i class="bi bi-shield-lock" style="color: var(--teal);"></i>
                <!-- style here makes just this icon teal inside the navy bar -->
                Welcome Back
            </div>

            <div class="card-body">

                <!-- Small subtitle -->
                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 22px;">
                    Sign in to manage your tasks
                    <!-- Short descriptive text below the header -->
                </p>

                <!-- Show error if login failed -->
                <?php if ($error != ""): ?>
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Login form -->
                <form action="login.php" method="POST">

                    <!-- Email field -->
                    <div class="form-group">
                        <label for="email">
                            <i class="bi bi-envelope" style="color: var(--teal);"></i>
                            Email Address
                            <!-- Teal icon beside the label -->
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="you@example.com"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <!-- Password field -->
                    <div class="form-group">
                        <label for="password">
                            <i class="bi bi-lock" style="color: var(--teal);"></i>
                            Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <!-- Login button — full width teal -->
                    <button type="submit" class="btn btn-primary btn-block" style="margin-top: 6px;">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>

                </form>

            </div>

            <!-- Card footer with link to register -->
            <div class="card-footer">
                Don't have an account?
                <a href="register.php">Create one here</a>
            </div>

        </div>
    </div>
</div>
</div>

</div>
</div>
</body>
</html>
