<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Categorie</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>

<?php include 'views/header.php'; ?>

<?php
include 'modules/database.php';
global $pdo;
try {
    $db = $pdo->query("SELECT * FROM catagorie");
    $games = $db->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Fout: Kan geen verbinding maken met de database.</div>';
    $games = [];
}
?>

<section class="intro">
    <h2>Categorieën</h2>
    <p>Kies een genre en ontdek de beste games in elke categorie.</p>
</section>
<main>
<div class="container">
    <?php foreach($games as $game): ?>
        <div class="card">
            <img src="<?php echo $game['img']; ?>" alt="<?php echo $game['genre']; ?>">
            <span><strong>Categorie:</strong> <?php echo $game['genre']; ?></span>
            <p><?php echo $game['beschrijving']; ?></p>
            <a href="product.php?id=<?php echo $game['id']; ?>" class="btn btn-primary">Bekijk games</a>
        </div>
    <?php endforeach; ?>
</div>
</main>
<?php include 'views/footer.php'; ?>

<script src="js/main.js"></script>
</body>
</html>