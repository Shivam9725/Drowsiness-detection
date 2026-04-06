<?php
// ============================================
// Database Configuration - EXAMPLE FILE
// Copy this file to config.php and fill in your actual values
// ============================================
define('DB_HOST', 'localhost');       // e.g. localhost
define('DB_USER', 'your_db_username'); // Your database user
define('DB_PASS', 'your_db_password'); // Your database password
define('DB_NAME', 'drowsiness_db');    // Your database name

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

$conn->set_charset('utf8mb4');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
