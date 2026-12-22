<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
include 'modules/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['naam'], $_POST['genre'], $_POST['beschrijving'], $_POST['prijs'], $_POST['catagorie_id'])) {
        $naam = $_POST['naam'];
        $genre = $_POST['genre'];
        $beschrijving = $_POST['beschrijving'];
        $prijs = $_POST['prijs'];
        $catagorie_id = $_POST['catagorie_id'];
        $img = '';

        if ($naam && $genre && $beschrijving && $prijs && $img && $catagorie_id && !$error) {
            $stmt = $pdo->prepare('INSERT INTO games (naam, genre, beschrijving, prijs, img, catagorie_id) VALUES (:naam, :genre, :beschrijving, :prijs, :img, :catagorie_id)');
            $stmt->bindParam(':naam', $naam);
            $stmt->bindParam(':genre', $genre);
            $stmt->bindParam(':beschrijving', $beschrijving);
            $stmt->bindParam(':prijs', $prijs);
            $stmt->bindParam(':img', $img);
            $stmt->bindParam(':catagorie_id', $catagorie_id);
            $stmt->execute();
            header('Location: admin_games.php');
            exit;
        }
    } else {
        $error = 'Vul alle velden in.';
    }
}
include 'views/header.php';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuw product toevoegen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<main>
<div class="container mt-5">
    <h2>Nieuw product toevoegen</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="naam" class="form-label">Naam</label>
            <input type="text" class="form-control" id="naam" name="naam" required>
        </div>
        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" class="form-control" id="genre" name="genre" required>
        </div>
        <div class="mb-3">
            <label for="beschrijving" class="form-label">Beschrijving</label>
            <textarea class="form-control" id="beschrijving" name="beschrijving" required></textarea>
        </div>
        <div class="mb-3">
            <label for="prijs" class="form-label">Prijs</label>
            <input type="number" step="0.01" class="form-control" id="prijs" name="prijs" required>
        </div>
        <div class="mb-3">
            <label for="img" class="form-label">Afbeelding (jpg, png, webp, gif, max 2MB)</label>
            <input type="file" class="form-control" id="img" name="img" accept="image/*" required>
        </div>
        <div class="mb-3">
            <label for="catagorie_id" class="form-label">Categorie ID</label>
            <input type="number" class="form-control" id="catagorie_id" name="catagorie_id" required>
        </div>
        <button type="submit" class="btn btn-primary">Toevoegen</button>
        <a href="admin_games.php" class="btn btn-secondary">Annuleren</a>
    </form>
</div>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 