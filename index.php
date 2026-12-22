<?php
session_start();

$populair = [
    ['id' => 1, 'naam' => 'Minecraft', 'img' => 'img/Minecraft.jpg'],
    ['id' => 2, 'naam' => 'Fortnite', 'img' => 'img/Fortnite.jpg'],
    ['id' => 5, 'naam' => 'GTA 5', 'img' => 'img/GTA_5.jpg'],
];

// Zonder database blijft de homepagina werken, alleen zonder deze twee blokken.
$categorieen = [];
$reviews = [];
try {
    require 'modules/database.php';
    $categorieen = $pdo->query('SELECT id, genre, img FROM catagorie ORDER BY genre')->fetchAll(PDO::FETCH_ASSOC);
    $reviews = $pdo->query('SELECT r.naam, r.review, r.game_id, g.naam AS game
        FROM reviews r JOIN games g ON g.id = r.game_id
        ORDER BY r.id DESC LIMIT 4')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Centrum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
    <link rel="stylesheet" href="css/home.css">
</head>
<body class="home">

<?php include 'views/header.php'; ?>

<main>
    <!-- intro met populaire games -->
    <section class="home-breedte home-intro">
        <div>
            <h1>Welkom bij Game Centrum</h1>
            <p>De plek voor eerlijke reviews en jouw mening over games.</p>
            <div class="home-knoppen">
                <a href="categorie.php" class="home-knop">Bekijk categorieën</a>
                <?php if (!isset($_SESSION['email'])): ?>
                    <a href="register.php" class="home-knop home-knop-rand">Account maken</a>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h2>Populaire games</h2>
            <div id="populair" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
                <div class="carousel-inner">
                    <?php foreach ($populair as $i => $game): ?>
                        <a href="detail.php?id=<?= $game['id'] ?>" class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                            <img src="<?= $game['img'] ?>" alt="">
                            <span class="home-bijschrift"><strong><?= $game['naam'] ?></strong> Bekijk game</span>
                        </a>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#populair" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Vorige</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#populair" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Volgende</span>
                </button>
            </div>
        </div>
    </section>

    <?php if ($categorieen): ?>
        <section class="home-breedte home-blok">
            <h2>Kies een categorie</h2>
            <div class="home-categorieen">
                <?php foreach ($categorieen as $c): ?>
                    <a href="product.php?id=<?= (int) $c['id'] ?>">
                        <img src="<?= htmlspecialchars($c['img']) ?>" alt="" loading="lazy">
                        <?= htmlspecialchars(trim($c['genre'])) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($reviews): ?>
        <section class="home-breedte home-blok">
            <h2>Laatste reviews</h2>
            <div class="home-reviews">
                <?php foreach ($reviews as $r): ?>
                    <a href="detail.php?id=<?= (int) $r['game_id'] ?>">
                        <h3><?= htmlspecialchars($r['game']) ?></h3>
                        <p><?= htmlspecialchars($r['review']) ?></p>
                        <!-- toon alleen het deel voor de @, niet het hele e-mailadres -->
                        <small>Door <?= htmlspecialchars(explode('@', $r['naam'])[0]) ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include 'views/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
