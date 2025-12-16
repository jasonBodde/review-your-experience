<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'views/header.php'; ?>

<main>
    <!-- intro sectie -->
    <section class="hero-grid">
        <div class="hero-text">
            <h1>Welkom bij Game Centrum</h1>
            <p>De plek voor eerlijke reviews en jouw mening over games.</p>
            <a href="categorie.php" class="cta-button">Bekijk categorieën</a>
        </div>
    </section>

    <!-- carousel sectie -->
    <section class="container mt-5">
        <h2 class="text-white mb-4">Populaire Games</h2>

        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <img src="img/Minecraft.jpg" class="d-block w-100" alt="Game 1">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
                        <h5>Minecraft</h5>
                        <a href="detail.php?id=1" class="btn btn-primary">Bekijk game</a>
                    </div>
                </div>

                <!-- slide 2 -->
                <div class="carousel-item">
                    <img src="img/Fortnite.jpg" class="d-block w-100" alt="Game 2">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
                        <h5>Fortnite</h5>
                        <a href="detail.php?id=2" class="btn btn-primary">Bekijk game</a>
                    </div>
                </div>

                <!-- slide 3 -->
                <div class="carousel-item">
                    <img src="img/GTA_5.jpg" class="d-block w-100" alt="Game 3">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
                        <h5>GTA 5</h5>
                        <a href="detail.php?id=5" class="btn btn-primary">Bekijk game</a>
                    </div>
                </div>

            </div>

            <!-- navigatieknoppen -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Vorige</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Volgende</span>
            </button>
        </div>
    </section>
</main>

<?php include 'views/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
