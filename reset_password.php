<?php
include 'db_connect.php';

$email = $_POST['email'];
$newPassword = password_hash($_POST['newPassword'], PASSWORD_DEFAULT);

$sql = "UPDATE user_details SET pwd=? WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss",$newPassword,$email);

if($stmt->execute()){
    echo "<script>alert('Password updated'); window.location='login.html';</script>";
}
?>