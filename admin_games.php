<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
include 'modules/database.php';

// Data ophalen
try {
    global $pdo;
    $games = $pdo->query('SELECT * FROM games')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Fout: Kan geen verbinding maken met de database.</div>';
    $games = [];
}

include 'views/header.php';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games beheren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<main>
    <div class="container mt-5">
        <h2>Games beheren</h2>
        <a href="admin_game_toevoegen.php" class="btn btn-success mb-3">Nieuw product toevoegen</a>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Naam</th>
                <th>Genre</th>
                <th>Prijs</th>
                <th>Acties</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($games as $game): ?>
                <tr>
                    <td><?php echo htmlspecialchars($game['id']); ?></td>
                    <td><?php echo htmlspecialchars($game['naam']); ?></td>
                    <td><?php echo htmlspecialchars($game['genre']); ?></td>
                    <td>€<?php echo htmlspecialchars($game['prijs']); ?></td>
                    <td>
                        <a href="admin_game_bewerken.php?id=<?php echo $game['id']; ?>" class="btn btn-primary btn-sm">Bewerken</a>
                        <a href="admin_game_verwijderen.php?id=<?php echo $game['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Weet je zeker dat je dit product wilt verwijderen?');">Verwijderen</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <a href="admin.php" class="btn btn-secondary">Terug naar admin dashboard</a>
    </div>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>