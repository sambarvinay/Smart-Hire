<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// ✅ Notification count (FIXED)
$stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

$count = $count ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seeker Dashboard</title>

<style>
* {
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:"Segoe UI", sans-serif;
}

/* SAME BACKGROUND */
body {
  background:url("https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1920&q=80") no-repeat center center/cover;
  height:100vh;
  display:flex;
  flex-direction:column;
  color:white;
}

/* TOP BAR */
.top-bar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 30px;
  background:rgba(0,0,0,0.7);
  backdrop-filter:blur(10px);
}

/* Notification */
.notification {
  position:relative;
  font-size:24px;
  cursor:pointer;
}

.badge {
  position:absolute;
  top:-6px;
  right:-10px;
  background:red;
  color:white;
  font-size:11px;
  padding:3px 6px;
  border-radius:50%;
}

/* Profile */
.profile-menu {
  position:relative;
  cursor:pointer;
}

.profile-menu img {
  width:40px;
  border-radius:50%;
}

/* Dropdown */
.dropdown {
  display:none;
  position:absolute;
  right:0;
  top:50px;
  background:#1f1f1f;
  border-radius:10px;
  overflow:hidden;
  min-width:150px;
}

.dropdown a {
  display:block;
  padding:10px;
  color:white;
  text-decoration:none;
}

.dropdown a:hover {
  background:#00c6ff;
  color:black;
}

/* DASHBOARD */
.dashboard {
  margin:auto;
  width:80%;
  max-width:900px;
  text-align:center;
  padding:40px;
  background:rgba(0,0,0,0.75);
  border-radius:16px;
  box-shadow:0 8px 25px rgba(0,0,0,0.5);
}

.dashboard h1 {
  font-size:2.5rem;
  color:#00c6ff;
}

.dashboard p {
  margin:20px 0 40px;
  color:#ddd;
}

/* Cards */
.options {
  display:flex;
  justify-content:space-around;
  flex-wrap:wrap;
  gap:20px;
}

.footer {
  text-align:center;
  padding:15px;
  font-size:14px;
  color:#ccc;
  background:rgba(0,0,0,0.6);
  backdrop-filter:blur(6px);
  position:fixed;
  bottom:0;
  width:100%;
}
    
.card {
  background:#1f1f1f;
  border-radius:14px;
  padding:30px 20px;
  width:250px;
  transition:0.3s;
  cursor:pointer;
}

.card:hover {
  transform:translateY(-8px);
  box-shadow:0 10px 20px rgba(0,198,255,0.5);
}

.card img {
  width:80px;
  margin-bottom:15px;
}

.card h2 {
  color:#00c6ff;
}

.card p {
  color:#ccc;
}
</style>
</head>

<body>

<!-- 🔹 TOP BAR -->
<div class="top-bar">

  <h2>Smart Hire</h2>

  <div style="display:flex; align-items:center; gap:20px;">

    <!-- 🔔 Notifications -->
    <div class="notification" onclick="window.location.href='notifications.php'">
      🔔
      <?php if($count > 0){ ?>
        <span class="badge"><?= $count ?></span>
      <?php } ?>
    </div>

    <!-- 👤 Profile -->
    <div class="profile-menu" onclick="toggleMenu()">
      <img src="https://img.icons8.com/fluency/48/user-male-circle.png">

      <div id="dropdown" class="dropdown">
        <a href="profile.php">👤 My Profile</a>
        <a href="notifications.php">🔔 Notifications</a>
        <a href="logout.php">🚪 Logout</a>
      </div>
    </div>

  </div>

</div>

<!-- 🔹 DASHBOARD -->
<div class="dashboard">

  <h1>Welcome <?= htmlspecialchars($username); ?>!</h1>
  <p>Manage your career goals with ease — create your professional resume or explore jobs tailored for you.</p>

  <div class="options">

    <div class="card" onclick="window.location.href='select_template.php'">
      <img src="https://img.icons8.com/fluency/96/resume.png">
      <h2>Create Resume</h2>
      <p>Build a professional resume in minutes.</p>
    </div>

    <div class="card" onclick="window.location.href='php/view_jobs.php'">
      <img src="https://img.icons8.com/fluency/96/job.png">
      <h2>View Jobs</h2>
      <p>Explore jobs tailored for your skills.</p>
    </div>

  </div>

</div>

<script>
function toggleMenu(){
  const menu = document.getElementById("dropdown");
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

window.onclick = function(e) {
  if (!e.target.closest('.profile-menu')) {
    document.getElementById("dropdown").style.display = "none";
  }
}
</script>
<div class="footer">
  © <?php echo date("Y"); ?> Smart Hire. All rights reserved.
</div>
</body>
</html>