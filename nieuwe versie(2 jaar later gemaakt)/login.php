<?php
require 'includes/bootstrap.php';

$game = (int) veld($_GET, 'game');
if (gebruiker()) {
    ga_naar('profiel.php');
}
$fout = '';
$email = '';
if (is_verzonden()) {
    $email = veld($_POST, 'email');
    $wachtwoord = is_string($_POST['wachtwoord'] ?? null) ? $_POST['wachtwoord'] : '';
    $account = query('SELECT id, role, password FROM users WHERE email = ? ORDER BY id LIMIT 1', [$email])->fetch();
    if ($account && wachtwoord_klopt($wachtwoord, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION = ['gebruiker_id' => $account['id']];
        ga_naar($game ? "game.php?id=$game" : ($account['role'] === 'admin' ? 'beheer.php' : 'profiel.php'));
    }
    $fout = 'Dit e-mailadres en wachtwoord horen niet bij elkaar.';
}
$titel = $actief = 'Inloggen';
require 'includes/header.php';
?>
<section class="wrap smal pagina">
    <h1>Inloggen</h1>
    <?php if ($fout): ?><p class="melding melding-fout" role="alert"><?= e($fout) ?></p><?php endif; ?>
    <form method="post" class="formulier">
        <?= csrf_veld() ?>
        <div><label for="email">E-mailadres</label><input id="email" name="email" type="email" autocomplete="username" value="<?= e($email) ?>" required></div>
        <div><label for="wachtwoord">Wachtwoord</label><input id="wachtwoord" name="wachtwoord" type="password" autocomplete="current-password" required></div>
        <button class="knop">Inloggen</button>
    </form>
    <p>Nog geen account? <a href="registreren.php">Maak er een aan</a>.</p>
</section>
<?php require 'includes/footer.php';
