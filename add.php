<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$stmt = $pdo->prepare("INSERT INTO students (name, email, course, user_id) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $email, $course, $user_id]);

header("Location: index.php");
?>