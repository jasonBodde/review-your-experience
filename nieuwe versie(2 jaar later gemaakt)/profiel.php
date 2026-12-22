<?php
require 'includes/bootstrap.php';

$ik = vereis_login();
$fout = '';
$email = $ik['email'];
if (is_verzonden()) {
    $email = veld($_POST, 'email');
    $nieuw = is_string($_POST['nieuw'] ?? null) ? $_POST['nieuw'] : '';
    $huidig = is_string($_POST['huidig'] ?? null) ? $_POST['huidig'] : '';
    if (!wachtwoord_klopt($huidig, $ik['password'])) {
        $fout = 'Je huidige wachtwoord klopt niet.';
    } elseif ($email !== $ik['email'] && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > MAX_TEKST)) {
        $fout = 'Vul een geldig e-mailadres in.';
    } elseif (query('SELECT 1 FROM users WHERE email = ? AND id <> ?', [$email, $ik['id']])->fetch()) {
        $fout = 'Er bestaat al een account met dit e-mailadres.';
    } elseif ($nieuw !== '' && strlen($nieuw) < MIN_WACHTWOORD) {
        $fout = 'Je nieuwe wachtwoord moet minstens ' . MIN_WACHTWOORD . ' tekens lang zijn.';
    } else {
        // Reviews zijn gekoppeld via het e-mailadres en verhuizen dus mee.
        db()->beginTransaction();
        query('UPDATE users SET email = ?, password = ? WHERE id = ?', [$email, $nieuw !== '' ? password_hash($nieuw, PASSWORD_DEFAULT) : $ik['password'], $ik['id']]);
        query('UPDATE reviews SET naam = ? WHERE naam = ?', [$email, $ik['email']]);
        db()->commit();
        meld('Je gegevens zijn bijgewerkt.');
        ga_naar('profiel.php');
    }
}
$reviews = query('SELECT r.*, g.naam AS game FROM reviews r JOIN games g ON g.id = r.game_id WHERE r.naam = ? ORDER BY r.id DESC', [$ik['email']])->fetchAll();

$titel = $actief = 'Mijn profiel';
require 'includes/header.php';
?>
<section class="wrap pagina">
    <h1>Mijn profiel</h1>
    <div class="reviews">
        <section>
            <h2>Mijn reviews</h2>
            <?php if (!$reviews): ?><p>Je hebt nog geen reviews geschreven.</p><a class="knop knop-licht" href="games.php">Zoek een game</a><?php endif; ?>
            <?php foreach ($reviews as $r): ?>
                <article class="review"><h3><a href="game.php?id=<?= (int) $r['game_id'] ?>"><?= e($r['game']) ?></a></h3><p><?= nl2br(e($r['review'])) ?></p><p class="klein"><?= aantal((int) $r['likes'], 'like', 'likes') ?></p></article>
            <?php endforeach; ?>
        </section>
        <section class="paneel">
            <h2>Mijn gegevens</h2>
            <?php if ($fout): ?><p class="melding melding-fout" role="alert"><?= e($fout) ?></p><?php endif; ?>
            <form method="post" class="formulier">
                <?= csrf_veld() ?>
                <div><label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="username" value="<?= e($email) ?>" required></div>
                <div><label for="nieuw">Nieuw wachtwoord</label><input id="nieuw" name="nieuw" type="password" autocomplete="new-password" minlength="<?= MIN_WACHTWOORD ?>"><p class="klein">Laat leeg om je wachtwoord te houden</p></div>
                <div><label for="huidig">Huidig wachtwoord</label><input id="huidig" name="huidig" type="password" autocomplete="current-password" required><p class="klein">Nodig om wijzigingen op te slaan</p></div>
                <button class="knop">Opslaan</button>
            </form>
        </section>
    </div>
</section>
<?php require 'includes/footer.php';
