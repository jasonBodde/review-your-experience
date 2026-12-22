<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
include 'modules/database.php';
if (!isset($_GET['id'])) {
    header('Location: admin_reviews.php');
    exit;
}
$review_id = (int)$_GET['id'];
$stmt = $pdo->prepare('DELETE FROM reviews WHERE id = :id');
$stmt->bindParam(':id', $review_id, PDO::PARAM_INT);
$stmt->execute();
header('Location: admin_reviews.php');
exit; 