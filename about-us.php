<?php include 'views/header.php'; ?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Over ons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<main>
    <!-- Hero sectie -->
    <section class="bg-primary text-white text-center py-5 mb-5">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Over Game Centrum</h1>
            <p class="lead mb-0">Dé betrouwbare plek voor de nieuwste games, eerlijke reviews en een actieve community van gamers.</p>
        </div>
    </section>

    <!-- Kernwaarden -->
    <section class="container mb-5">
        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-4">
                <div class="card h-100 text-center shadow-sm p-4 border-0">
                    <i class="bi bi-shield-check" style="font-size:2.5rem; color:var(--link);"></i>
                    <span class="badge bg-primary mt-3 mb-2" style="font-size:1.1em;">Betrouwbaarheid</span>
                    <p class="text-muted">Wij garanderen objectieve en eerlijke reviews, zodat jij altijd weet waar je aan toe bent.</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100 text-center shadow-sm p-4 border-0">
                    <i class="bi bi-controller" style="font-size:2.5rem; color:var(--link);"></i>
                    <span class="badge bg-primary mt-3 mb-2" style="font-size:1.1em;">Altijd Actueel</span>
                    <p class="text-muted">Blijf op de hoogte van de nieuwste releases, trends en updates in de gamewereld.</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100 text-center shadow-sm p-4 border-0">
                    <i class="bi bi-people" style="font-size:2.5rem; color:var(--link);"></i>
                    <span class="badge bg-primary mt-3 mb-2" style="font-size:1.1em;">Community</span>
                    <p class="text-muted">Deel jouw mening, lees ervaringen van anderen en word onderdeel van een groeiende gamers-community.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Missie -->
    <section class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-4 shadow-sm border-0">
                    <h3 class="mb-3 text-primary"><i class="bi bi-bullseye"></i> Onze Missie</h3>
                    <p>Game Centrum wil gamers helpen bij het maken van de beste keuzes. Wij geloven in transparantie, eerlijkheid en het delen van kennis. Samen bouwen we aan een plek waar iedere gamer zich thuis voelt en gehoord wordt.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to action -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h4 class="mb-3">Word lid van onze community!</h4>
            <p class="mb-4">Maak een account aan, deel je eigen reviews en ontdek wat andere gamers vinden van de nieuwste titels.</p>
            <a href="register.php" class="btn btn-primary btn-lg"><i class="bi bi-person-plus"></i> Registreer nu</a>
        </div>
    </section>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>