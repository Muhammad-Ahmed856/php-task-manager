<?php
// ============================================================
// db.php — Database Connection File
// Include this file on every page that needs the database
// ============================================================

$host     = "localhost"; // The server where MySQL is running
$dbname   = "task_app";  // The name of your database
$username = "root";      // Your MySQL username (default in XAMPP is root)
$password = "";          // Your MySQL password (default in XAMPP is empty)

// Try to connect to the database
try {

    // PDO connects PHP to MySQL using the details above
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Show errors clearly so we can fix them easily
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Return results as arrays like $row['title'] instead of $row[0]
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // If connection fails, stop the page and show the error
    die("Could not connect to database: " . $e->getMessage());
}
?>
