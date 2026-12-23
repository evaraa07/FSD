<?php
require 'connect.php';

if (isset($_POST['name'])) {
    $sql = "INSERT INTO students (name, course) VALUES (?, ?)";
    $query = $pdo->prepare($sql);
    $query->execute([$_POST['name'], $_POST['course']]);
}
header("Location: index.php");
exit;