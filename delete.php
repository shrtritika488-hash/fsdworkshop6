<?php
include 'db.php';

// Get student ID
$id = $_GET['id'];

// Delete student
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
?>