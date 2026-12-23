<?php
require 'connect.php';
$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE students SET name = ?, course = ? WHERE id = ?");
    $stmt->execute([trim($_POST['name']), $_POST['course'], $id]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$s = $stmt->fetch();

if (!$s) {
    exit('Student not found');
}
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
  <h1>Edit Student</h1>
  <form method="post">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($s['name']) ?>" required>

    <label for="course">Course</label>
    <select id="course" name="course">
      <option <?= $s['course'] === 'BIT' ? 'selected' : '' ?>>BIT</option>
      <option <?= $s['course'] === 'BBA' ? 'selected' : '' ?>>BBA</option>
    </select>

    <button type="submit">Save</button>
  </form>
</div>
</body>
</html>
