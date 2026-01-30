<?php
// test_db.php - upload and visit yourdomain.rf.gd/test_db.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "config.php";
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ DB Connection SUCCESS!<br>";
echo "Host: " . $DB_HOST . "<br>";
echo "DB: " . $DB_NAME . "<br>";

// Test users table
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "✅ Users table exists<br>";
} else {
    echo "❌ Create users table first<br>";
}
$conn->close();
?>
