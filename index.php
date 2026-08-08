<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db_connect.php';

$email = $_POST['email'] ?? '';
$pwd1  = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($email) || empty($pwd1)) {
        echo "<script>
            alert('Please enter both email and password');
            window.location.href = 'login.html';
        </script>";
        exit;
    }

    // ==============================
    // 🔹 1️⃣ CHECK ADMIN
    // ==============================
    $stmt = $conn->prepare("SELECT id, name, email, password FROM Admin WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();
        $storedPassword = $row['password'];

        if (verifyPassword($pwd1, $storedPassword)) {

            $_SESSION['id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = 'Admin';

            header("Location: /php/admin_dashboard.php");
            exit;
        }
    }

    // ==============================
    // 🔹 2️⃣ CHECK USER
    // ==============================
    $stmt = $conn->prepare("SELECT id, userName, email, pwd FROM user_details WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();
        $storedPassword = $row['pwd'];

        if (verifyPassword($pwd1, $storedPassword)) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['userName'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = 'user';

            header("Location: dashboard2.php");
            exit;
        }
    }

    // ==============================
    // 🔹 3️⃣ CHECK PROVIDER
    // ==============================
    $stmt = $conn->prepare("SELECT id, company_name, company_email, password FROM provider_details WHERE company_email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();
        $storedPassword = $row['password'];

        if (verifyPassword($pwd1, $storedPassword)) {

            $_SESSION['provider_id'] = $row['id'];
            $_SESSION['name'] = $row['company_name'];
            $_SESSION['email'] = $row['company_email'];
            $_SESSION['role'] = 'provider';

            header("Location: recruiter-dashboard.php");
            exit;
        }
    }

    // ❌ If nothing matched
    echo "<script>
        alert('Invalid email or password');
        window.location.href = 'login.html';
    </script>";
    exit;
}


// ===================================
// 🔐 Password Verification Function
// ===================================
function verifyPassword($inputPassword, $storedPassword) {

    // If password is bcrypt hash (starts with $2y$)
    if (preg_match('/^\$2y\$/', $storedPassword)) {
        return password_verify($inputPassword, $storedPassword);
    }

    // Otherwise treat as plain text
    return $inputPassword === $storedPassword;
}
?>