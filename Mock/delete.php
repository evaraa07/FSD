<?php
require 'connect.php';

if (isset($_POST['id'])) {
    $query = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $query->execute([$_POST['id']]);
}
header("Location: index.php");
exit;