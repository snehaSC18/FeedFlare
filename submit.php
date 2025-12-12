<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$name = trim($_POST['name'] ?? ''); $rating = (int)($_POST['rating'] ?? 0); $message = trim($_POST['message'] ?? '');
if ($name === '' || $rating < 1 || $rating > 5) { header("Location: index.php?error=" . urlencode("Please enter a valid name and rating.")); exit; }
$stmt = $mysqli->prepare("INSERT INTO feedback (name, rating, message) VALUES (?, ?, ?)"); 
$stmt->bind_param('sis', $name, $rating, $message); $stmt->execute(); $stmt->close();
header('Location: index.php?success=1'); exit; ?>