<?php
// ============================================================
// reset_admin_password.php — Admin Password Reset Script
// ============================================================
// ONE-TIME USE SCRIPT: Resets the admin password to "password"
// 
// HOW TO USE:
// 1. Open your browser and go to:
//    http://localhost/task-app/reset_admin_password.php
// 2. The admin password will be reset to "password"
// 3. Delete this file when done (for security)
//
// Admin Login Details After Reset:
// Email:    admin@example.com
// Password: password
// ============================================================

require 'auth.php';
require 'db.php';

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    try {
        // Generate a fresh hash for the password "password"
        $newPassword = "password";
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update the admin user's password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, 'admin@example.com']);
        
        $success = true;
        $message = "✓ Admin password has been successfully reset to 'password'";
        
    } catch (Exception $e) {
        $message = "✗ Error: " . $e->getMessage();
    }
}

$pageTitle = "Reset Admin Password";
require 'header_layout.php';
?>

<!-- ============================================================
     RESET ADMIN PASSWORD SCRIPT
     ============================================================ -->
<div style="margin-top: 40px;">
<div class="center-wrapper">
    <div class="center-card">

        <div class="card">

            <!-- Header bar -->
            <div class="card-header card-header-navy">
                <i class="bi bi-exclamation-triangle" style="color: var(--teal);"></i>
                Admin Password Reset
            </div>

            <div class="card-body">

                <!-- Warning message -->
                <div class="alert alert-warning" style="margin-bottom: 20px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>This is a one-time setup script.</strong> It will reset the admin password to its default value.
                </div>

                <!-- Show result message -->
                <?php if (!empty($message)): ?>
                    <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>" style="margin-bottom: 20px;">
                        <i class="bi <?php echo $success ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill'; ?>"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- If not yet submitted, show confirmation form -->
                <?php if (empty($message)): ?>
                    
                    <p style="margin-bottom: 20px; color: var(--text-muted);">
                        This will reset the admin account password to <strong>password</strong>.
                    </p>

                    <div style="background-color: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                        <p style="margin: 0; font-size: 14px; color: #555;">
                            <strong>After reset:</strong><br>
                            Email: <code>admin@example.com</code><br>
                            Password: <code>password</code>
                        </p>
                    </div>

                    <form action="reset_admin_password.php" method="POST">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset Admin Password
                        </button>
                    </form>

                <?php else: ?>
                    
                    <div style="margin-top: 20px;">
                        <h5 style="color: var(--navy); margin-bottom: 15px;">Next Steps:</h5>
                        <ol style="margin-bottom: 20px;">
                            <li>Go to <a href="login.php" style="color: var(--teal);">Login Page</a></li>
                            <li>Use email: <code>admin@example.com</code></li>
                            <li>Use password: <code>password</code></li>
                            <li>After logging in, change your password in your account settings</li>
                            <li><strong>Delete this file (reset_admin_password.php) for security</strong></li>
                        </ol>
                        <p style="color: #d32f2f; font-weight: bold;">
                            ⚠️ WARNING: Delete this script file when done!
                        </p>
                    </div>

                    <a href="login.php" class="btn btn-primary btn-block">
                        <i class="bi bi-box-arrow-in-right"></i> Go to Login
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>
</div>
</div>

</body>
</html>
