<?php
session_start();

include_once 'functions.php';

if(!isLoggedIn() || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: index.php');
    exit;
}
include 'views/header.php';
?>


<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<main>
    <div class="container py-5">
        <div class="d-flex align-items-center mb-4">
            <span class="icon me-4"><i class="bi bi-person-circle" style="font-size:2.5rem;"></i></span>
            <div>
                <h1 class="mb-1">Admin dashboard <span class="badge bg-danger ms-2">Admin</span></h1>
                <p class="mb-0">Welkom, <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
                <a href="admin_games.php" class="card text-center shadow-sm text-decoration-none">
                    <div class="card-body py-4">
                        <i class="bi bi-controller" style="font-size:2rem;"></i>
                        <h5 class="card-title mt-2">Games beheren</h5>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a href="admin_reviews.php" class="card text-center shadow-sm text-decoration-none">
                    <div class="card-body py-4">
                        <i class="bi bi-chat-dots" style="font-size:2rem;"></i>
                        <h5 class="card-title mt-2">Reviews beheren</h5>
                    </div>
                </a>
            </div>
            <div class="col-12">
                <a href="index.php" class="btn btn-secondary w-100 py-3 mt-2"><i class="bi bi-house"></i> Terug naar site</a>
            </div>
        </div>
    </div>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


