<?php
session_start();
include 'db_connect.php';

$id = $_SESSION['provider_id'];

$res = $conn->query("SELECT * FROM jobs WHERE provider_id=$id");

while($job = $res->fetch_assoc()){
    echo "<h3>".$job['title']."</h3>";
    echo "<a href='delete_job.php?id=".$job['id']."'>Delete</a>";
}
?>