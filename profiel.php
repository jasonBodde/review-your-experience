<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'modules/database.php';

$user_id = $_SESSION['user_id'];
$email = $_SESSION['email'];

// Haal gebruikersgegevens op
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();

// Haal reviews van de gebruiker op (op basis van email)
$reviewsStmt = $pdo->prepare('
    SELECT r.*, g.naam as game_naam, g.img as game_img 
    FROM reviews r 
    JOIN games g ON r.game_id = g.id 
    WHERE r.naam = :email 
    ORDER BY r.id DESC
');
$reviewsStmt->bindParam(':email', $email);
$reviewsStmt->execute();
$userReviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);

// Haal gelikete reviews op (reviews met likes > 0)
$likedReviewsStmt = $pdo->prepare('
    SELECT r.*, g.naam as game_naam, g.img as game_img 
    FROM reviews r 
    JOIN games g ON r.game_id = g.id 
    WHERE r.likes > 0 
    ORDER BY r.likes DESC, r.id DESC
');
$likedReviewsStmt->execute();
$likedReviews = $likedReviewsStmt->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $new_email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $new_password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS));
    $update_password = !empty($new_password);

    if (empty($new_email) || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Vul een geldig e-mailadres in.';
    } else {
        try {
            if ($update_password) {
                $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $pdo->prepare('UPDATE users SET email = :email, password = :password WHERE id = :id');
                $update->bindParam(':email', $new_email);
                $update->bindParam(':password', $hashedPassword);
                $update->bindParam(':id', $user_id, PDO::PARAM_INT);
                $update->execute();
            } else {
                $update = $pdo->prepare('UPDATE users SET email = :email WHERE id = :id');
                $update->bindParam(':email', $new_email);
                $update->bindParam(':id', $user_id, PDO::PARAM_INT);
                $update->execute();
            }
            $_SESSION['email'] = $new_email;
            $success = 'Gegevens succesvol bijgewerkt!';
            $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch();
            
            // Refresh reviews na email update
            $reviewsStmt = $pdo->prepare('
                SELECT r.*, g.naam as game_naam, g.img as game_img 
                FROM reviews r 
                JOIN games g ON r.game_id = g.id 
                WHERE r.naam = :email 
                ORDER BY r.id DESC
            ');
            $reviewsStmt->bindParam(':email', $new_email);
            $reviewsStmt->execute();
            $userReviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = 'Fout bij bijwerken: ' . $e->getMessage();
        }
    }
}
include 'views/header.php';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn Profiel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body class="profile-page">
<main>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12">
                <div class="card profile-card p-5 mb-5 mx-auto" style="max-width: 1100px;">
                    <div class="d-flex align-items-center mb-4">
                        <span class="icon me-4"><i class="bi bi-person-circle"></i></span>
                        <div>
                            <h2 class="mb-1">Mijn Profiel
                                <?php if ($user['role'] === 'admin'): ?>
                                    <span class="badge bg-danger ms-2">Admin</span>
                                <?php endif; ?>
                            </h2>
                            <span class="badge bg-primary badge-role"><?php echo htmlspecialchars($user['role']); ?></span>
                            <?php if ($user['role'] === 'admin'): ?>
                                <div class="mt-2">
                                    <a href="admin.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-speedometer2"></i> Terug naar admin dashboard</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($success): ?>
                        <div class="alert alert-success mb-3"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger mb-3"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="post" action="">
                        <div class="row g-3 align-items-stretch">
                            <div class="col-md-6 d-flex flex-column h-100 justify-content-between">
                                <label for="email" class="form-label">E-mailadres</label>
                                <input type="email" class="form-control flex-grow-1" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="col-md-6 d-flex flex-column h-100 justify-content-between">
                                <label for="password" class="form-label">Nieuw wachtwoord (optioneel)</label>
                                <p class="text-muted mb-2">Laat leeg om niet te wijzigen</p>
                                <input type="password" class="form-control flex-grow-1" id="password" name="password">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" name="update" class="btn btn-primary px-4">Gegevens bijwerken</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-12">
                <div class="card shadow-sm h-100" style="border-radius: 1.2rem; min-height: 500px;">
                    <div class="card-header bg-primary text-white" style="border-radius: 1.2rem 1.2rem 0 0;">
                        <h4 class="mb-0"><i class="bi bi-chat-left-text"></i> Mijn reviews</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($userReviews)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($userReviews as $review): ?>
                                    <div class="list-group-item border-0 px-0 mb-3 pb-3" style="border-bottom: 1px solid var(--lijn) !important;">
                                        <div class="d-flex align-items-start gap-3">
                                            <img src="<?php echo htmlspecialchars($review['game_img']); ?>" alt="<?php echo htmlspecialchars($review['game_naam']); ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-2"><?php echo htmlspecialchars($review['game_naam']); ?></h6>
                                                <p class="mb-2 text-muted"><?php echo htmlspecialchars($review['review']); ?></p>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-success"><i class="bi bi-hand-thumbs-up"></i> <?php echo $review['likes']; ?> likes</span>
                                                    <a href="detail.php?id=<?php echo $review['game_id']; ?>" class="btn btn-outline-primary btn-sm">Bekijk game</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-chat-left-text text-muted" style="font-size: 4rem;"></i>
                                <h5 class="mt-4 mb-3">Nog geen reviews</h5>
                                <p class="text-muted mb-4">Je hebt nog geen reviews geschreven.</p>
                                <a href="product.php" class="btn btn-primary">Bekijk games</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</body>
</html> 