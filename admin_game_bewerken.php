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

// Haal huidige gegevens op
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM games WHERE id = :id');
$stmt->bindParam(':id', $game_id, PDO::PARAM_INT);
$stmt->execute();
$game = $stmt->fetch();
if (!$game) {
    header('Location: admin_games.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['naam'], $_POST['genre'], $_POST['beschrijving'], $_POST['prijs'], $_POST['img'], $_POST['catagorie_id'])) {
        $naam = $_POST['naam'];
        $genre = $_POST['genre'];
        $beschrijving = $_POST['beschrijving'];
        $prijs = $_POST['prijs'];
        $img = $_POST['img'];
        $catagorie_id = $_POST['catagorie_id'];

        $update = $pdo->prepare('UPDATE games SET naam = :naam, genre = :genre, beschrijving = :beschrijving, prijs = :prijs, img = :img, catagorie_id = :catagorie_id WHERE id = :id');
        $update->bindParam(':naam', $naam);
        $update->bindParam(':genre', $genre);
        $update->bindParam(':beschrijving', $beschrijving);
        $update->bindParam(':prijs', $prijs);
        $update->bindParam(':img', $img);
        $update->bindParam(':catagorie_id', $catagorie_id);
        $update->bindParam(':id', $game_id, PDO::PARAM_INT);
        $update->execute();
        header('Location: admin_games.php');
        exit;
    } else {
        echo '<div class="alert alert-danger">Vul alle velden in.</div>';
    }
}
include 'views/header.php';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<main>
    <div class="container mt-5">
        <h2>Product bewerken</h2>
        <form method="post" action="">
            <div class="mb-3">
                <label for="naam" class="form-label">Naam</label>
                <input type="text" class="form-control" id="naam" name="naam" value="<?php echo htmlspecialchars($game['naam']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="genre" class="form-label">Genre</label>
                <input type="text" class="form-control" id="genre" name="genre" value="<?php echo htmlspecialchars($game['genre']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="beschrijving" class="form-label">Beschrijving</label>
                <textarea class="form-control" id="beschrijving" name="beschrijving" required><?php echo htmlspecialchars($game['beschrijving']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="prijs" class="form-label">Prijs</label>
                <input type="number" step="0.01" class="form-control" id="prijs" name="prijs" value="<?php echo htmlspecialchars($game['prijs']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="img" class="form-label">Afbeelding (URL of pad voorbeeld img/Fortnite.jpg)</label>
                <input type="text" class="form-control" id="img" name="img" value="<?php echo htmlspecialchars($game['img']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="catagorie_id" class="form-label">Categorie ID</label>
                <input type="number" class="form-control" id="catagorie_id" name="catagorie_id" value="<?php echo htmlspecialchars($game['catagorie_id']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Opslaan</button>
            <a href="admin_games.php" class="btn btn-secondary">Annuleren</a>
        </form>
    </div>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 