<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// ✅ FETCH PROFILE IMAGE
$stmt = $conn->prepare("SELECT profile_image FROM user_details WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_image);
$stmt->fetch();
$stmt->close();

$profile_image = $profile_image ?: 'default.png';

// ✅ FETCH RESUME
$stmt = $conn->prepare("SELECT resume_path FROM resumes WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($resume_path);
$stmt->fetch();
$stmt->close();

// ✅ FETCH ATS SCORE
$stmt = $conn->prepare("SELECT MAX(ats_score) FROM seeker_job_match WHERE seeker_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($ats_score);
$stmt->fetch();
$stmt->close();

$ats_score = $ats_score ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ATS Dashboard</title>

<style>
body {
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

.container {
    width:90%;
    max-width:1200px;
    margin:auto;
    padding:40px 0;
}

.top-section {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#1c1c1c;
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
}

.profile {
    display:flex;
    align-items:center;
}

.profile img {
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #00c6ff;
    margin-right:20px;
}

.ats-box {
    text-align:center;
}

.progress-bar {
    width:250px;
    background:#333;
    border-radius:50px;
    overflow:hidden;
    margin-top:10px;
}

.progress {
    height:20px;
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    width: <?php echo intval($ats_score); ?>%;
    text-align:center;
    font-size:12px;
}

.section {
    background:#1c1c1c;
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
}

.resume-preview {
    width:100%;
    height:600px;
    border:none;
    border-radius:10px;
}

.buttons {
    display:flex;
    gap:20px;
    margin-top:20px;
}

.btn {
    padding:10px 20px;
    background:#00c6ff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:black;
    text-decoration:none;
    font-weight:bold;
}

.btn:hover {
    background:#0072ff;
    color:white;
}
</style>

</head>
<body>

<div class="container">

    <!-- PROFILE + ATS -->
    <div class="top-section">

        <div class="profile">
            <img src="uploads/profile/<?php echo htmlspecialchars($profile_image); ?>">
            <div>
                <h2><?php echo htmlspecialchars($username); ?></h2>
                <p>Welcome back to your career dashboard</p>
            </div>
        </div>

        <div class="ats-box">
            <h3>ATS Score</h3>
            <div class="progress-bar">
                <div class="progress">
                    <?php echo intval($ats_score); ?>%
                </div>
            </div>
        </div>

    </div>

    <!-- RESUME SECTION -->
    <div class="section">
        <h3>Resume Preview</h3>

        <?php if(!empty($resume_path)) { ?>
            <a href="<?php echo $resume_path; ?>" target="_blank">
                <iframe class="resume-preview" 
                    src="<?php echo $resume_path; ?>">
                </iframe>
            </a>
        <?php } else { ?>
            <p>No resume generated yet.</p>
        <?php } ?>

        <div class="buttons">
            <a class="btn" href="select_template.php">Create / Update Resume</a>
            <a class="btn" href="upload_profile.php">Update Profile Picture</a>
            <a class="btn" href="php/view_jobs.php">View Jobs</a>
        </div>
    </div>

</div>

</body>
</html>