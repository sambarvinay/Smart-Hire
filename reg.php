<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';
session_start();

$fname = $_POST['fname'];
$email = $_POST['email'];
$pwd   = password_hash($_POST['pwd'], PASSWORD_DEFAULT);

// ✅ Let DB handle AUTO_INCREMENT ID (BEST PRACTICE)
$sql = "INSERT INTO user_details (userName, email, pwd) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fname, $email, $pwd);

if ($stmt->execute()) {

    $userId = $stmt->insert_id; // ✅ get correct ID

    // ✅ FIX SESSION VARIABLES
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $fname;  // ⚠️ IMPORTANT (was wrong before)

    header("Location: dashboard2.php");
    exit;

} else {
    echo "Error: " . $stmt->error;
}
?>