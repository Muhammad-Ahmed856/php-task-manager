<?php
// ============================================================
// auth.php — Session & Login Helper File
// Include this file on every page of the project
// ============================================================

// session_start() lets us use $_SESSION to remember the logged-in user
// It must be called before anything else on the page
session_start();


// ------------------------------------------------------------
// Function: isLoggedIn()
// Returns true if the user is logged in, false if not
// ------------------------------------------------------------
function isLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        return true;  // user_id exists in session = user is logged in
    }
    return false; // user_id not found = user is not logged in
}


// ------------------------------------------------------------
// Function: requireLogin()
// Redirects to login page if the user is not logged in
// Use this at the top of every protected page
// ------------------------------------------------------------
function requireLogin() {
    if (isLoggedIn() == false) {
        header("Location: login.php"); // Send user to the login page
        exit(); // Stop loading the rest of this page
    }
}


// ------------------------------------------------------------
// Function: isAdmin()
// Returns true if the logged-in user has the 'admin' role
// ------------------------------------------------------------
function isAdmin() {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        return true;  // User is an admin
    }
    return false; // User is not an admin
}


// ------------------------------------------------------------
// Function: userId()
// Returns the ID of the currently logged-in user
// ------------------------------------------------------------
function userId() {
    return $_SESSION['user_id']; // Get user ID from session
}


// ------------------------------------------------------------
// Function: userName()
// Returns the name of the currently logged-in user
// ------------------------------------------------------------
function userName() {
    return $_SESSION['name']; // Get user name from session
}
?>
