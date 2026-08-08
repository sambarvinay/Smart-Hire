<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'] ?? $_SESSION['provider_id'];

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];

$target = "uploads/profile/" . time() . "_" . $_FILES['image']['name'];
move_uploaded_file($_FILES['image']['tmp_name'], $target);

if(isset($_SESSION['user_id'])){
    $sql = "UPDATE user_details SET userName=?, email=?, mobile=?, profile_image=? WHERE id=?";
} else {
    $sql = "UPDATE provider_details SET company_name=?, company_email=?, mobile=?, profile_image=? WHERE id=?";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi",$name,$email,$mobile,$target,$user_id);
$stmt->execute();

header("Location: dashboard2.php");
?>