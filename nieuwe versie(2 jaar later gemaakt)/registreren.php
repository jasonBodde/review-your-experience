<?php
require 'includes/bootstrap.php';

if (gebruiker()) {
    ga_naar('profiel.php');
}
$fouten = [];
$email = '';
if (is_verzonden()) {
    $email = veld($_POST, 'email');
    $wachtwoord = is_string($_POST['wachtwoord'] ?? null) ? $_POST['wachtwoord'] : '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > MAX_TEKST) {
        $fouten['email'] = 'Vul een geldig e-mailadres in, zoals naam@voorbeeld.nl.';
    } elseif (query('SELECT 1 FROM users WHERE email = ?', [$email])->fetch()) {
        $fouten['email'] = 'Er bestaat al een account met dit e-mailadres.';
    }
    if (strlen($wachtwoord) < MIN_WACHTWOORD) {
        $fouten['wachtwoord'] = 'Kies een wachtwoord van minstens ' . MIN_WACHTWOORD . ' tekens.';
    }
    if (!$fouten) {
        query("INSERT INTO users (email, password, role) VALUES (?, ?, 'member')", [$email, password_hash($wachtwoord, PASSWORD_DEFAULT)]);
        $id = db()->lastInsertId();
        session_regenerate_id(true);
        $_SESSION = ['gebruiker_id' => $id];
        meld('Je account is aangemaakt. Zoek een game en schrijf je eerste review.');
        ga_naar('games.php');
    }
}
$titel = 'Account maken';
require 'includes/header.php';
?>
<section class="wrap smal pagina">
    <h1>Account maken</h1>
    <form method="post" class="formulier">
        <?= csrf_veld() ?>
        <div><label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="username" value="<?= e($email) ?>" required>
            <p class="klein">Bij je reviews tonen we alleen het deel voor de @.</p>
            <?php if (isset($fouten['email'])): ?><p class="fout"><?= e($fouten['email']) ?></p><?php endif; ?></div>
        <div><label for="wachtwoord">Wachtwoord</label><input id="wachtwoord" name="wachtwoord" type="password" autocomplete="new-password" minlength="<?= MIN_WACHTWOORD ?>" required>
            <p class="klein">Minstens <?= MIN_WACHTWOORD ?> tekens</p>
            <?php if (isset($fouten['wachtwoord'])): ?><p class="fout"><?= e($fouten['wachtwoord']) ?></p><?php endif; ?></div>
        <button class="knop">Account maken</button>
    </form>
    <p>Heb je al een account? <a href="login.php">Log in</a>.</p>
</section>
<?php require 'includes/footer.php';
