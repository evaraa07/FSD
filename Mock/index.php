<?php
require 'connect.php';
$result = $pdo->query("SELECT * FROM students");
$rows = $result->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Class List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <!-- form to add a student -->
  <form action="add.php" method="post" class="box">
    <label>Student name:</label>
    <input type="text" name="name" required>
    <label>Course:</label>
    <select name="course">
      <option>BIT</option>
      <option>BBA</option>
    </select>
    <button>Save student</button>
  </form>

  <?php if (count($rows) == 0) { ?>
    <p>Nothing here yet.</p>
  <?php } ?>

  <!-- one card for each student -->
  <?php foreach ($rows as $row) { ?>
    <div class="box">
      <b><?php echo htmlspecialchars($row['name']); ?></b>
      <p><?php echo htmlspecialchars($row['course']); ?></p>
      <a href="update.php?id=<?php echo $row['id']; ?>">Change</a>
      <form action="delete.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <button class="red">Remove</button>
      </form>
    </div>
  <?php } ?>
</body>
</html>