<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
include 'modules/database.php';

if (!isset($_GET['id'])) {
    header('Location: admin_games.php');
    exit;
}
$game_id = (int)$_GET['id'];

try {
    global $pdo;

    // Verwijder het product
    $stmt = $pdo->prepare('DELETE FROM games WHERE id = :id');
    $stmt->bindParam(':id', $game_id, PDO::PARAM_INT);
    $stmt->execute();
} catch (PDOException $e) {
    echo 'Fout bij verwijderen: ' . $e->getMessage();
}
header('Location: admin_games.php');
exit; 