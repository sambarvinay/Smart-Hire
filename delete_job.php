<?php
include 'db_connect.php';
$id = $_GET['id'];

$conn->query("DELETE FROM jobs WHERE id=$id");

header("Location: manage_jobs.php");
?>