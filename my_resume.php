<?php
session_start();
include 'db_connect.php';

$id = $_SESSION['user_id'];

$res = $conn->query("SELECT * FROM resumes WHERE id=$id")->fetch_assoc();
?>

<h2>Your Resume</h2>
<iframe src="<?= $res['resume_path'] ?>" width="100%" height="600"></iframe>

<a href="select_template.php">Update Resume</a>