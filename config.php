<?php
// ============================================
// Database connection settings
// XAMPP defaults: username "root", password "" (empty)
// ============================================

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "lms_db";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Groq AI API Configuration
define('GROQ_API_KEY', 'Place');

// Start the session on every page that includes this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>