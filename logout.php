<?php
// ============================================================
// logout.php — Logout Page
// Destroys the session and redirects to the login page
// ============================================================

require 'auth.php'; // Load auth.php to use session_start()

// Destroy all session data (removes user_id, name, role)
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>
