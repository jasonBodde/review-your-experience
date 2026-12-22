<?php
// Verwacht: $titel. Optioneel: $actief (naam van het menu-item).
$actief ??= '';
$melding = $_SESSION['melding'] ?? null;
unset($_SESSION['melding']);
$menu = ['games.php' => 'Games', 'over-ons.php' => 'Over ons', 'contact.php' => 'Contact'];
if (gebruiker()) {
    $menu['profiel.php'] = 'Mijn profiel';
}
if (is_admin()) {
    $menu['beheer.php'] = 'Beheer';
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titel) ?> | Game Centrum</title>
    <meta name="description" content="Eerlijke gamereviews, geschreven door gamers.">
    <link rel="icon" href="assets/icoon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<a class="skip" href="#inhoud">Naar de inhoud</a>
<header class="kop">
    <div class="wrap kop-rij">
        <a class="merk" href="index.php"><svg class="icoon" width="32" height="32" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M16 1l13 7.5v15L16 31 3 23.500v-15z" style="fill:var(--accent)"/><path d="M11.500 11h9c3 0 4.300 3 4.700 6.500.3 2.600-2.700 3.300-4 1.300l-.9-1.300h-8.600l-.9 1.300c-1.300 2-4.300 1.300-4-1.300C7.200 14 8.500 11 11.500 11z" style="fill:var(--op-accent)"/><path d="M12 12.700v3M10.500 14.200h3M18.700 14.200h.01M20.800 14.200h.01" style="stroke:var(--accent)" stroke-width="1.300" stroke-linecap="round"/></svg>Game Centrum</a>
        <button class="menu-knop" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
        <nav class="menu" id="menu" aria-label="Hoofdmenu">
            <?php foreach ($menu as $menu_url => $menu_naam): ?>
                <a href="<?= $menu_url ?>"<?= $actief === $menu_naam ? ' aria-current="page"' : '' ?>><?= $menu_naam ?></a>
            <?php endforeach; ?>
            <?php if (gebruiker()): ?>
                <form method="post" action="uitloggen.php"><?= csrf_veld() ?><button class="linkknop">Uitloggen</button></form>
            <?php else: ?>
                <a href="login.php"<?= $actief === 'Inloggen' ? ' aria-current="page"' : '' ?>>Inloggen</a>
                <a class="knop knop-klein" href="registreren.php">Account maken</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="inhoud">
<?php if ($melding): ?>
    <div class="wrap"><p class="melding melding-<?= e($melding['soort']) ?>" role="status"><?= e($melding['tekst']) ?></p></div>
<?php endif; ?>
