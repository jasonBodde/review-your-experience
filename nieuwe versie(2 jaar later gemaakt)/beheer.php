<?php
require 'includes/bootstrap.php';
require 'includes/uploads.php';
vereis_admin();

$tabs = ['games' => 'Games', 'reviews' => 'Reviews', 'berichten' => 'Berichten'];
$tab = isset($tabs[veld($_GET, 'tab')]) ? veld($_GET, 'tab') : 'games';

if (is_verzonden()) {
    $id = (int) veld($_POST, 'id');
    if ($tab === 'games') {
        // Reviews horen bij de game en gaan dus mee weg.
        $img = query('SELECT img FROM games WHERE id = ?', [$id])->fetchColumn();
        db()->beginTransaction();
        query('DELETE FROM reviews WHERE game_id = ?', [$id]);
        query('DELETE FROM games WHERE id = ?', [$id]);
        db()->commit();
        verwijder_upload((string) $img);
        meld('De game is verwijderd.');
    } elseif ($tab === 'reviews') {
        query('DELETE FROM reviews WHERE id = ?', [$id]);
        meld('De review is verwijderd.');
    } else {
        query('DELETE FROM contactberichten WHERE id = ?', [$id]);
        meld('Het bericht is verwijderd.');
    }
    ga_naar("beheer.php?tab=$tab");
}
$verwijder = fn (int $id, string $vraag) => '<form method="post" data-bevestig="' . e($vraag) . '">' . csrf_veld()
    . '<input type="hidden" name="id" value="' . $id . '"><button class="linkknop gevaar">Verwijderen</button></form>';

$titel = $actief = 'Beheer';
require 'includes/header.php';
?>
<section class="wrap pagina">
    <div class="blok-kop"><h1>Beheer</h1><?php if ($tab === 'games'): ?><a class="knop" href="beheer-game.php">Game toevoegen</a><?php endif; ?></div>
    <nav class="tabs" aria-label="Beheer">
        <?php foreach ($tabs as $sleutel => $naam): ?><a href="beheer.php?tab=<?= $sleutel ?>"<?= $tab === $sleutel ? ' aria-current="page"' : '' ?>><?= $naam ?></a><?php endforeach; ?>
    </nav>
    <div class="tabel">
    <?php if ($tab === 'games'): ?>
        <table>
            <thead><tr><th>Game</th><th>Genre</th><th class="getal">Prijs</th><th class="getal">Reviews</th><th><span class="sr">Acties</span></th></tr></thead>
            <tbody><?php foreach (query(GAMES_SQL . ' ORDER BY g.naam') as $g): ?>
                <tr><td><a href="game.php?id=<?= (int) $g['id'] ?>"><?= e($g['naam']) ?></a></td><td><?= e($g['categorie']) ?></td><td class="getal"><?= prijs($g['prijs']) ?></td><td class="getal"><?= (int) $g['aantal_reviews'] ?></td>
                    <td class="acties"><a href="beheer-game.php?id=<?= (int) $g['id'] ?>">Bewerken</a><?= $verwijder((int) $g['id'], $g['naam'] . ' verwijderen' . ($g['aantal_reviews'] ? ', inclusief ' . aantal((int) $g['aantal_reviews'], 'review' , 'reviews') : '') . '?') ?></td></tr>
            <?php endforeach; ?></tbody>
        </table>
    <?php elseif ($tab === 'reviews'): ?>
        <table>
            <thead><tr><th>Game</th><th>Geschreven door</th><th>Review</th><th class="getal">Likes</th><th><span class="sr">Acties</span></th></tr></thead>
            <tbody><?php foreach (query('SELECT r.*, g.naam AS game FROM reviews r JOIN games g ON g.id = r.game_id ORDER BY r.id DESC') as $r): ?>
                <tr><td><a href="game.php?id=<?= (int) $r['game_id'] ?>"><?= e($r['game']) ?></a></td><td><?= e($r['naam']) ?></td><td class="breed"><?= e($r['review']) ?></td><td class="getal"><?= (int) $r['likes'] ?></td><td class="acties"><?= $verwijder((int) $r['id'], 'Deze review verwijderen?') ?></td></tr>
            <?php endforeach; ?></tbody>
        </table>
    <?php else: ?>
        <table>
            <thead><tr><th>Datum</th><th>Van</th><th>Bericht</th><th><span class="sr">Acties</span></th></tr></thead>
            <tbody><?php foreach (query('SELECT * FROM contactberichten ORDER BY id DESC') as $b): ?>
                <tr><td class="datum"><?= date('d-m-Y H:i', strtotime($b['datum'])) ?></td><td><?= e($b['naam']) ?><br><a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a></td><td class="breed"><?= nl2br(e($b['bericht'])) ?></td><td class="acties"><?= $verwijder((int) $b['id'], 'Dit bericht verwijderen?') ?></td></tr>
            <?php endforeach; ?></tbody>
        </table>
    <?php endif; ?>
    </div>
</section>
<?php require 'includes/footer.php';
