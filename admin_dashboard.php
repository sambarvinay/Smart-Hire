<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../db_connect.php';

// 🔹 HANDLE APPROVE / REJECT
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = intval($_GET['id']);
    $action = $_GET['action'];

    $sql = ($action === 'approve')
        ? "UPDATE provider_details SET approval_status = 1 WHERE id = ?"
        : "UPDATE provider_details SET approval_status = 0 WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "<script>
        alert('Action successful!');
        window.location.href='admin_dashboard.php';
    </script>";
    exit;
}

// 🔹 SEARCH + FILTER
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM provider_details WHERE 1";

$params = [];
$types = "";

// Search
if (!empty($search)) {
    $sql .= " AND company_name LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

// Filter
if ($status !== "") {
    $sql .= " AND approval_status = ?";
    $params[] = $status;
    $types .= "i";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
* {
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:"Segoe UI", sans-serif;
}

body {
  background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
  color:white;
}

/* NAVBAR */
.navbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 30px;
  background:rgba(0,0,0,0.7);
}

.navbar h2 {
  color:#00c6ff;
}

/* PROFILE */
.profile-menu {
  position:relative;
  cursor:pointer;
}

.profile-menu img {
  width:40px;
  border-radius:50%;
}

.dropdown {
  display:none;
  position:absolute;
  right:0;
  top:50px;
  background:#1f1f1f;
  border-radius:10px;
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

/* CONTAINER */
.container {
  width:90%;
  margin:40px auto;
  background:rgba(0,0,0,0.75);
  padding:20px;
  border-radius:15px;
}

/* SEARCH */
form {
  display:flex;
  gap:10px;
  margin-bottom:20px;
}

input, select {
  padding:8px;
  border-radius:5px;
  border:none;
}

button {
  padding:8px 15px;
  background:#00c6ff;
  border:none;
  border-radius:5px;
  cursor:pointer;
}

button:hover {
  background:#0072ff;
  color:white;
}

/* TABLE */
table {
  width:100%;
  border-collapse:collapse;
}

th, td {
  padding:12px;
  text-align:center;
}

th {
  background:#00c6ff;
  color:black;
}

tr {
  border-bottom:1px solid #444;
}

tr:hover {
  background:rgba(255,255,255,0.05);
}

/* STATUS */
.status-approved {
  color:#2ecc71;
  font-weight:bold;
}

.status-pending {
  color:#f39c12;
  font-weight:bold;
}

/* BUTTONS */
.btn {
  padding:6px 12px;
  border-radius:5px;
  text-decoration:none;
  color:white;
}

.approve {
  background:#27ae60;
}

.reject {
  background:#c0392b;
}

.btn:hover {
  opacity:0.8;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <h2>Admin Panel</h2>

  <div class="profile-menu" onclick="toggleMenu()">
    <img src="https://img.icons8.com/fluency/48/user-male-circle.png">

    <div id="dropdown" class="dropdown">
      <a href="../login.html">🚪 Logout</a>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="container">

<h2>Recruiter Approval Requests</h2>

<!-- 🔍 SEARCH + FILTER -->
<form method="GET">
  <input type="text" name="search" placeholder="Search company..."
         value="<?= htmlspecialchars($search) ?>">

  <select name="status">
    <option value="">All</option>
    <option value="1" <?= ($status==="1") ? "selected" : "" ?>>Approved</option>
    <option value="0" <?= ($status==="0") ? "selected" : "" ?>>Pending</option>
  </select>

  <button type="submit">Search</button>
</form>

<table>
<tr>
  <th>ID</th>
  <th>Company</th>
  <th>Email</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id']; ?></td>
  <td><?= htmlspecialchars($row['company_name']); ?></td>
  <td><?= htmlspecialchars($row['company_email']); ?></td>

  <td>
    <?php if ($row['approval_status'] == 1) { ?>
      <span class="status-approved">Approved</span>
    <?php } else { ?>
      <span class="status-pending">Pending</span>
    <?php } ?>
  </td>

  <td>
    <a class="btn approve"
       onclick="return confirm('Approve this recruiter?')"
       href="?action=approve&id=<?= $row['id']; ?>">Approve</a>

    <a class="btn reject"
       onclick="return confirm('Reject this recruiter?')"
       href="?action=reject&id=<?= $row['id']; ?>">Reject</a>
  </td>
</tr>
<?php } ?>

</table>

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

</body>
</html>