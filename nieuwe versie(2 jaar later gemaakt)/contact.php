<?php
require 'includes/bootstrap.php';

$fouten = [];
$naam = $bericht = '';
$email = gebruiker()['email'] ?? '';
if (is_verzonden()) {
    $naam = veld($_POST, 'naam');
    $email = veld($_POST, 'email');
    $bericht = veld($_POST, 'bericht');
    if ($naam === '' || mb_strlen($naam) > MAX_TEKST) {
        $fouten['naam'] = 'Vul je naam in.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > MAX_TEKST) {
        $fouten['email'] = 'Vul een geldig e-mailadres in, zoals naam@voorbeeld.nl.';
    }
    if ($bericht === '' || mb_strlen($bericht) > 5000) {
        $fouten['bericht'] = 'Schrijf een bericht van maximaal 5000 tekens.';
    }
    if (!$fouten) {
        query('INSERT INTO contactberichten (naam, email, bericht) VALUES (?, ?, ?)', [$naam, $email, $bericht]);
        meld('Bedankt, je bericht is verstuurd.');
        ga_naar('contact.php');
    }
}
$toon_fout = fn (string $v) => isset($fouten[$v]) ? '<p class="fout">' . e($fouten[$v]) . '</p>' : '';
$titel = $actief = 'Contact';
require 'includes/header.php';
?>
<section class="wrap pagina">
    <h1>Contact</h1>
    <p class="lead">Heb je een vraag, opmerking of suggestie? Laat het ons weten.</p>
    <div class="contact">
        <form method="post" class="formulier">
            <?= csrf_veld() ?>
            <div><label for="naam">Naam</label><input id="naam" name="naam" autocomplete="name" maxlength="<?= MAX_TEKST ?>" value="<?= e($naam) ?>" required><?= $toon_fout('naam') ?></div>
            <div><label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($email) ?>" required><?= $toon_fout('email') ?></div>
            <div><label for="bericht">Bericht</label><textarea id="bericht" name="bericht" rows="6" maxlength="5000" required><?= e($bericht) ?></textarea><?= $toon_fout('bericht') ?></div>
            <button class="knop">Bericht versturen</button>
        </form>
        <div>
            <img src="img/bedrijf_locatie.png" alt="Kaart met de locatie van Game Centrum" width="1407" height="862">
            <address>Brasserskade 1, 2612 CA Delft<br>06 1234567<br><a href="mailto:info@gamecentrum.nl">info@gamecentrum.nl</a></address>
        </div>
    </div>
</section>
<?php require 'includes/footer.php';
