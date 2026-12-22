<?php
require 'includes/bootstrap.php';

$id = (int) veld($_GET, 'id');
$game = query(GAMES_SQL . ' WHERE g.id = ?', [$id])->fetch();
if (!$game) {
    http_response_code(404);
    $titel = 'Game niet gevonden';
    require 'includes/header.php';
    echo '<section class="wrap pagina leeg"><h1>Deze game bestaat niet</h1><p>Misschien is de game verwijderd.</p><a class="knop" href="games.php">Bekijk alle games</a></section>';
    require 'includes/footer.php';
    exit;
}

$fout = '';
$tekst = '';
if (is_verzonden()) {
    if (!gebruiker()) {
        meld('Log eerst in om een review te schrijven of te liken.', 'fout');
        ga_naar("login.php?game=$id");
    }
    if (isset($_POST['like'])) {
        // Eén like per review per sessie.
        $review_id = (int) veld($_POST, 'like');
        if (empty($_SESSION['likes'][$review_id])
            && query('UPDATE reviews SET likes = likes + 1 WHERE id = ? AND game_id = ?', [$review_id, $id])->rowCount()) {
            $_SESSION['likes'][$review_id] = true;
        }
        ga_naar("game.php?id=$id#reviews");
    }
    $tekst = str_replace("\r\n", "\n", veld($_POST, 'review'));
    if ($tekst === '') {
        $fout = 'Schrijf eerst je review.';
    } elseif (mb_strlen($tekst) > MAX_TEKST) {
        $fout = 'Je review mag maximaal ' . MAX_TEKST . ' tekens lang zijn.';
    } else {
        query('INSERT INTO reviews (naam, review, likes, game_id) VALUES (?, ?, 0, ?)', [gebruiker()['email'], $tekst, $id]);
        meld('Je review is geplaatst.');
        ga_naar("game.php?id=$id");
    }
}
$reviews = query('SELECT * FROM reviews WHERE game_id = ? ORDER BY id DESC', [$id])->fetchAll();
$img = e(afbeelding($game['img']));

$titel = $game['naam'];
$actief = 'Games';
require 'includes/header.php';
?>
<article class="wrap pagina">
    <p class="kruimel"><a href="games.php">Games</a> / <a href="games.php?categorie=<?= (int) $game['catagorie_id'] ?>"><?= e($game['categorie']) ?></a></p>
    <div class="game">
        <div class="game-beeld"><img class="waas" src="<?= $img ?>" alt=""><img src="<?= $img ?>" alt="Afbeelding van <?= e($game['naam']) ?>"></div>
        <div>
            <h1><?= e($game['naam']) ?></h1>
            <p class="game-prijs"><?= prijs($game['prijs']) ?></p>
            <p><?= nl2br(e(trim($game['beschrijving']))) ?></p>
            <?php if (is_admin()): ?><a class="knop knop-licht" href="beheer-game.php?id=<?= $id ?>">Game bewerken</a><?php endif; ?>
        </div>
    </div>

    <div class="reviews" id="reviews">
        <section>
            <h2><?= $reviews ? aantal(count($reviews), 'review', 'reviews') : 'Reviews' ?></h2>
            <?php if (!$reviews): ?><p>Nog niemand heeft deze game beoordeeld. Schrijf jij de eerste review?</p><?php endif; ?>
            <?php foreach ($reviews as $r): $geliket = !empty($_SESSION['likes'][$r['id']]); ?>
                <article class="review">
                    <h3><?= e(weergavenaam($r['naam'])) ?></h3>
                    <p><?= nl2br(e($r['review'])) ?></p>
                    <form method="post">
                        <?= csrf_veld() ?>
                        <button class="like" name="like" value="<?= (int) $r['id'] ?>"<?= $geliket ? ' disabled' : '' ?>><?= $geliket ? 'Geliket' : 'Vind ik leuk' ?> <span><?= (int) $r['likes'] ?></span></button>
                    </form>
                </article>
            <?php endforeach; ?>
        </section>
        <section class="paneel">
            <h2>Schrijf een review</h2>
            <?php if (gebruiker()): ?>
                <form method="post" class="formulier">
                    <?= csrf_veld() ?>
                    <div>
                        <label for="review">Wat vind je van deze game?</label>
                        <textarea id="review" name="review" rows="5" maxlength="<?= MAX_TEKST ?>" data-teller="teller" required<?= $fout ? ' aria-invalid="true" aria-describedby="review-fout"' : '' ?>><?= e($tekst) ?></textarea>
                        <p class="klein" id="teller">Maximaal <?= MAX_TEKST ?> tekens</p>
                        <?php if ($fout): ?><p class="fout" id="review-fout"><?= e($fout) ?></p><?php endif; ?>
                    </div>
                    <p class="klein">Je review verschijnt onder de naam <?= e(weergavenaam(gebruiker()['email'])) ?>.</p>
                    <button class="knop">Review plaatsen</button>
                </form>
            <?php else: ?>
                <p>Je hebt een account nodig om een review te plaatsen.</p>
                <p class="knoppen"><a class="knop" href="login.php?game=<?= $id ?>">Inloggen</a><a class="knop knop-licht" href="registreren.php">Account maken</a></p>
            <?php endif; ?>
        </section>
    </div>
</article>
<?php require 'includes/footer.php';
