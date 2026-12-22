<?php
require 'includes/bootstrap.php';
$titel = $actief = 'Over ons';
require 'includes/header.php';
?>
<section class="wrap pagina tekst">
    <h1>Over Game Centrum</h1>
    <p class="lead">Game Centrum helpt gamers bij het maken van de beste keuzes. We geloven in transparantie, eerlijkheid en het delen van kennis.</p>
    <h2>Eerlijke reviews</h2>
    <p>Reviews worden geschreven door gamers zelf. Zo weet je vooraf waar je aan toe bent.</p>
    <h2>Games in elk genre</h2>
    <p>Van survival tot sport: je vindt per genre een overzicht met beschrijving, prijs en reviews.</p>
    <h2>Jouw mening telt</h2>
    <p>Lees de ervaringen van anderen en laat weten wat jij van een game vindt. Zo bouwen we samen aan een plek waar iedere gamer zich thuis voelt.</p>
    <?php if (!gebruiker()): ?><p><a class="knop" href="registreren.php">Account maken</a></p><?php endif; ?>
</section>
<?php require 'includes/footer.php';
