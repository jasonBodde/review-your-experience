<?php
// Start de sessie als die nog niet gestart is
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'modules/database.php';
global $pdo;

try {
    //hier filter je op categorie-id als die in de URL staat
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $sql    = "SELECT * FROM games WHERE catagorie_id = ?";
        $params = [(int)$_GET['id']];
    } else {
        //hier laat ik zien dat alleen ingelogde gebruikers alle games mogen zien
        if (!isset($_SESSION['email'])) {
            header('Location: categorie.php');
            exit;
        }
        $sql    = "SELECT * FROM games";
        $params = [];
    }

    $stmt  = $pdo->prepare($sql);
    $stmt->execute($params);
    $games = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Fout: Kan geen verbinding maken met de database.</div>';
    $games = [];
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<?php include 'views/header.php'; ?>

<main>
    <div class="container-fluid py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Games</h2>
            <a href="categorie.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Terug naar categorieën
            </a>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($games as $game): ?>
                <div class="col-12 col-lg-6">
                    <div class="card h-100 shadow-sm p-4" style="border-radius:1.5rem; min-height:320px;">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-5">
                                <img src="<?= htmlspecialchars($game['img']) ?>"
                                     alt="<?= htmlspecialchars($game['naam']) ?>"
                                     class="img-fluid rounded-start"
                                     style="object-fit:cover; height:260px; width:100%; border-radius:1rem;">
                            </div>
                            <div class="col-md-7">
                                <div class="card-body d-flex flex-column h-100">
                                    <h3 class="card-title mb-2"><?= htmlspecialchars($game['naam']) ?></h3>
                                    <span class="badge bg-primary mb-2">
                                            <?= htmlspecialchars($game['genre']) ?>
                                        </span>
                                    <p class="card-text mb-2"
                                       style="flex-grow:1; font-size:1.1em; max-height:120px; overflow:hidden;">
                                        <?= htmlspecialchars($game['beschrijving']) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto mb-2">
                                        <span class="fw-bold fs-5">€<?= htmlspecialchars($game['prijs']) ?></span>
                                        <a href="detail.php?id=<?= $game['id'] ?>"
                                           class="btn btn-primary btn-lg">Meer info</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'views/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
