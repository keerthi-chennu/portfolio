<?php
// =============================================
// DATABASE CONFIGURATION FILE
// This file connects PHP to MySQL database
// =============================================

// Database connection settings
// These are the DEFAULT XAMPP settings
$host = "localhost";      // Server name (localhost for XAMPP)
$username = "root";       // Default XAMPP MySQL username
$password = "";           // Default XAMPP MySQL password (empty)
$database = "portfolio_db"; // Our database name

// Create connection using mysqli_connect()
// mysqli_connect(hostname, username, password, database)
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    // If connection failed, stop and show error
    die("❌ Connection failed: " . mysqli_connect_error());
}

// Optional: Set character encoding to support special characters
mysqli_set_charset($conn, "utf8mb4");

// If we reach here, connection is successful!
// echo "✅ Connected to database successfully!"; // Uncomment to test
?>
