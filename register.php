<?php
// ============================================================
// register.php — Register Page
// ============================================================

require 'auth.php';
require 'db.php';

// Already logged in — go to task list
if (isLoggedIn()) {
    header("Location: tasks.php");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['password_confirm']);

    // Validate name
    if ($name == "") {
        $errors[] = "Please enter your name.";
    }

    // Validate email
    if ($email == "") {
        $errors[] = "Please enter your email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "This email is already registered.";
        }
    }

    // Validate password
    if ($password == "") {
        $errors[] = "Please enter a password.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    } elseif ($password != $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Save if no errors
    if (count($errors) == 0) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword, 'user']);

        $newUserId = $pdo->lastInsertId();

        // Log the user in right away
        $_SESSION['user_id'] = $newUserId;
        $_SESSION['name']    = $name;
        $_SESSION['role']    = 'user';

        $_SESSION['success'] = "Welcome, " . htmlspecialchars($name) . "! Your account has been created.";
        header("Location: tasks.php");
        exit();
    }
}

$pageTitle = "Register";
require 'header_layout.php';
?>


<!-- ============================================================
     REGISTER PAGE LAYOUT
     ============================================================ -->
<div style="margin-top: 30px;">
<div class="center-wrapper">
    <div class="center-card-wide"> <!-- Slightly wider card for register -->

        <div class="card">

            <!-- Green header bar -->
            <div class="card-header card-header-green">
                <i class="bi bi-person-plus-fill"></i>
                Create Your Account
            </div>

            <div class="card-body">

                <!-- Short subtitle -->
                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 22px;">
                    Fill in the details below to get started
                </p>

                <!-- Show all errors -->
                <?php if (count($errors) > 0): ?>
                    <div class="alert alert-error">
                        <div>
                            <?php foreach ($errors as $err): ?>
                                <div style="margin-bottom: 4px;">
                                    <!-- margin-bottom adds a small gap between each error line -->
                                    <i class="bi bi-x-circle-fill"></i>
                                    <?php echo $err; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Registration form -->
                <form action="register.php" method="POST">

                    <!-- Full name -->
                    <div class="form-group">
                        <label for="name">
                            <i class="bi bi-person" style="color: var(--teal);"></i>
                            Full Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            placeholder="John Doe"
                            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">
                            <i class="bi bi-envelope" style="color: var(--teal);"></i>
                            Email Address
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

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">
                            <i class="bi bi-lock" style="color: var(--teal);"></i>
                            Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="At least 6 characters"
                            required
                        >
                    </div>

                    <!-- Confirm password -->
                    <div class="form-group">
                        <label for="password_confirm">
                            <i class="bi bi-lock-fill" style="color: var(--teal);"></i>
                            Confirm Password
                        </label>
                        <input
                            type="password"
                            name="password_confirm"
                            id="password_confirm"
                            placeholder="Type your password again"
                            required
                        >
                    </div>

                    <!-- Register button -->
                    <button type="submit" class="btn btn-success btn-block" style="margin-top: 6px;">
                        <i class="bi bi-person-check"></i> Create Account
                    </button>

                </form>
            </div>

            <!-- Footer with link back to login -->
            <div class="card-footer">
                Already have an account?
                <a href="login.php">Sign in here</a>
            </div>

        </div>
    </div>
</div>
</div>

</div>
</div>
</body>
</html>
