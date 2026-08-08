<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $companyName = $_POST['cName'];
    $companyEmail = $_POST['cEmail'];
    $password = $_POST['password'];

    // Hash password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT * FROM provider_details WHERE company_email = ?");
    $check->bind_param("s", $companyEmail);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already registered! Please log in.'); window.location.href='index.php';</script>";
        exit;
    }

    // ✅ Correct INSERT query (matches your table)
    $stmt = $conn->prepare("INSERT INTO provider_details (company_name, company_email, password, approval_status) VALUES (?, ?, ?, 0)");
    $stmt->bind_param("sss", $companyName, $companyEmail, $hashedPassword);

    if ($stmt->execute()) {
        // Create session
        $_SESSION['provider_id'] = $stmt->insert_id;
        $_SESSION['name'] = $companyName;

        header("Location: recruiter-dashboard.php");
        exit;
    } else {
        echo "Error inserting record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
