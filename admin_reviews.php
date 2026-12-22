<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
include 'modules/database.php';
include 'views/header.php';

$reviews = $pdo->query('SELECT * FROM reviews')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Reviews beheren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<main>
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 1000px;">
            <h2 class="mb-4">Reviews beheren</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Naam</th>
                            <th>Review</th>
                            <th>Likes</th>
                            <th>Game ID</th>
                            <th>Acties</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($review['id']); ?></td>
                            <td><?php echo htmlspecialchars($review['naam']); ?></td>
                            <td><?php echo htmlspecialchars($review['review']); ?></td>
                            <td><?php echo htmlspecialchars($review['likes']); ?></td>
                            <td><?php echo htmlspecialchars($review['game_id']); ?></td>
                            <td>
                                <a href="admin_review_verwijderen.php?id=<?php echo $review['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Weet je zeker dat je deze review wilt verwijderen?');">Verwijderen</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="admin.php" class="btn btn-secondary btn-sm mt-4"><i class="bi bi-arrow-left"></i> Terug naar admin dashboard</a>
        </div>
    </div>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 