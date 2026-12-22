<?php
session_start();
require 'modules/database.php';

// 1) Controleer id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: categorie.php');
    exit;
}
$gameId = (int)$_GET['id'];

$errors  = [];
$success = '';
$reviews = [];
$game    = null;

// 2) Haal game en reviews op
try {
    $stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
    $stmt->execute([$gameId]);
    $game = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE game_id = ? ORDER BY id DESC");
    $stmt->execute([$gameId]);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Databasefout: " . $e->getMessage());
}

// 3) Like‐button verwerken
if (isset($_POST['review-like'])) {
    $reviewId = (int)($_POST['review-id'] ?? 0);
    if ($reviewId) {
        $pdo->prepare("UPDATE reviews SET likes = likes + 1 WHERE id = ?")
            ->execute([$reviewId]);
    }
    header("Location: detail.php?id={$gameId}");
    exit;
}

//nieuwe review toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    if (empty($_SESSION['user_id'])) {
        $errors['login'] = "Je moest inloggen om een review te schrijven.";
    } else {
        $tekst = trim($_POST['review'] ?? '');
        $agree = isset($_POST['agree']);
        if ($tekst === '') {
            $errors['review'] = "Vul je review in.";
        }
        if (!$agree) {
            $errors['agree'] = "Je moest akkoord gaan.";
        }
        if (empty($errors)) {
            // 4a) haal e-mail op
            $userStmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
            $userStmt->execute([$_SESSION['user_id']]);
            $userEmail = $userStmt->fetchColumn();
            // 4b) insert review met likes=0
            $ins = $pdo->prepare("
                INSERT INTO reviews (naam, review, game_id, likes)
                VALUES (?, ?, ?, 0)
            ");
            $ins->execute([$userEmail, $tekst, $gameId]);
            $success = "Review succesvol opgeslagen!";
            // 4c) herlaad reviews
            $stmt = $pdo->prepare("SELECT * FROM reviews WHERE game_id = ? ORDER BY id DESC");
            $stmt->execute([$gameId]);
            $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $game ? htmlspecialchars($game['naam']) : 'Game detail' ?></title>
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body class="bg-light">

<!-- nav -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Game Review</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="product.php">Bekijk games</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="categorie.php">Categorieën</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="about-us.php">Over ons</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if (empty($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Inloggen</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Registreren</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="profiel.php">Mijn profiel</a></li>
                    <li class="nav-item"><a class="nav-link" href="uitloggen.php">Uitloggen</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container-fluid py-5">
    <?php if (!$game): ?>
        <div class="alert alert-danger">Dit spel bestaat niet.</div>
    <?php else: ?>

        <!-- terug‐knop -->
        <div class="mb-4">
            <a href="product.php?id=<?= $game['catagorie_id'] ?>" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Terug naar producten
            </a>
        </div>

        <!-- Row: afbeelding en details -->
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <img src="<?= htmlspecialchars($game['img']) ?>"
                     alt="<?= htmlspecialchars($game['naam']) ?>"
                     class="img-fluid rounded shadow-sm"
                     style="object-fit:cover; height:520px; width:100%;">
            </div>
            <div class="col-md-6">
                <h2><?= htmlspecialchars($game['naam']) ?></h2>
                <span class="badge bg-primary"><?= htmlspecialchars($game['genre']) ?></span>
                <p class="mt-3"><?= nl2br(htmlspecialchars($game['beschrijving'])) ?></p>
                <p class="fw-bold">€<?= htmlspecialchars($game['prijs']) ?></p>
            </div>
        </div>

        <!-- Row: review‐form en reviews -->
        <div class="row g-4 mt-5">
            <!-- Form -->
            <div class="col-md-6">
                <div class="card p-4 h-100 shadow-sm">
                    <h4>Laat een review achter</h4>
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if (!empty($errors['login'])): ?>
                        <div class="alert alert-warning"><?= $errors['login'] ?></div>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label" for="review">Review</label>
                                <textarea id="review" name="review" class="form-control" rows="3"><?= htmlspecialchars($_POST['review'] ?? '') ?></textarea>
                                <?php if (!empty($errors['review'])): ?>
                                    <div class="text-danger small"><?= $errors['review'] ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agree" name="agree"
                                    <?= isset($_POST['agree']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="agree">Akkoord met voorwaarden</label>
                                <?php if (!empty($errors['agree'])): ?>
                                    <div class="text-danger small"><?= $errors['agree'] ?></div>
                                <?php endif; ?>
                            </div>
                            <button name="send" class="btn btn-primary">Verzenden</button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-lock-fill" style="font-size:3rem;"></i>
                            <p>Log in om een review te schrijven.</p>
                            <a href="login.php" class="btn btn-primary me-2">Inloggen</a>
                            <a href="register.php" class="btn btn-outline-primary">Registreren</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Reviews -->
            <div class="col-md-6">
                <div class="card p-4 h-100 shadow-sm">
                    <h4>Reviews</h4>
                    <?php if (count($reviews)): ?>
                        <div class="list-group">
                            <?php foreach ($reviews as $r): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($r['naam']) ?></strong><br>
                                        <?= nl2br(htmlspecialchars($r['review'])) ?>
                                    </div>
                                    <form method="post" class="m-0">
                                        <input type="hidden" name="review-id" value="<?= $r['id'] ?>">
                                        <button name="review-like" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-hand-thumbs-up"></i> <?= $r['likes'] ?>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Nog geen reviews.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php endif; ?>
</main>


<footer class="bg-dark text-light py-4 mt-5">
    <div class="container text-center">
        &copy; <?= date('Y') ?> Game Review
    </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
