<?php
require 'db.php';

$student_id = $_GET['id'];


$statement = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
$statement->execute([$student_id]);

header("Location: select.php");
exit;
?>