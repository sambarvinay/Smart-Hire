<?php
session_start();

// ✅ Step 1: Save selected template into session
if (isset($_POST['template'])) {
    $_SESSION['template'] = $_POST['template'];
}

// ✅ Step 2: Check if session variable exists
if (!isset($_SESSION['template'])) {
    header("Location: select_template.php");
    exit;
}

$templateName = $_SESSION['template'];
$templatePath = "templates/$templateName.html"; // or "templates/$templateName/template.html" if nested

// ✅ Step 3: Check template exists
if (!file_exists($templatePath)) {
    die("Template not found at: $templatePath");
}

// ✅ Step 4: Extract placeholders
$templateContent = file_get_contents($templatePath);
preg_match_all('/{{(.*?)}}/', $templateContent, $matches);
$fields = array_unique($matches[1]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fill Resume Details</title>
  <style>
    body { font-family: Arial, sans-serif; background: #eef2f3; padding: 20px; }
    .form-container { max-width: 700px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    input, textarea { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
    textarea { resize: vertical; }
    button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Fill Details for <?= htmlspecialchars(ucfirst($templateName)) ?></h2>
    <form action="generate-resume.php" method="POST">
      <?php foreach ($fields as $field): ?>
        <label><strong><?= ucfirst($field) ?>:</strong></label><br>
        <?php
        $isTextArea = (
          str_contains($field, 'summary') ||
          str_contains($field, 'skills') ||
          str_contains($field, 'experience') ||
          str_contains($field, 'education') ||
          str_contains($field, 'description')
        );
        ?>
        <?php if ($isTextArea): ?>
          <textarea name="<?= htmlspecialchars($field) ?>" rows="4" required></textarea><br>
        <?php else: ?>
          <input type="text" name="<?= htmlspecialchars($field) ?>" required><br>
        <?php endif; ?>
      <?php endforeach; ?>
      <button type="submit">Generate Resume</button>
    </form>
  </div>
</body>
</html>