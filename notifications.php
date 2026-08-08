<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$result = $conn->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$result->bind_param("i", $user_id);
$result->execute();
$res = $result->get_result();
?>

<h2>Notifications</h2>
$conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$user_id");
<?php while($row = $res->fetch_assoc()) { ?>
    <div style="background:#222; padding:10px; margin:10px; border-radius:5px;">
        <p><?= htmlspecialchars($row['message']); ?></p>
        <small><?= $row['created_at']; ?></small>
    </div>
<?php } ?>