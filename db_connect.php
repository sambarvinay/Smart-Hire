<?php
// db_connect.php
$servername = "sql109.infinityfree.com";
$username   = "if0_39906265";
$password   = "Vinay24122003";
$database   = "if0_39906265_JobNotification";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
