<?php
require 'includes/bootstrap.php';

$populair = query(GAMES_SQL . ' ORDER BY aantal_reviews DESC, g.naam LIMIT 5')->fetchAll();
$uitgelicht = array_shift($populair);
$reviews = query('SELECT r.naam, r.review, r.likes, r.game_id, g.naam AS game
    FROM reviews r JOIN games g ON g.id = r.game_id ORDER BY r.id DESC LIMIT 4')->fetchAll();

$titel = 'Eerlijke gamereviews';
require 'includes/header.php';
?>
<section class="wrap intro">
    <div>
        <h1>Weet wat je speelt voordat je koopt</h1>
        <p class="lead">Lees eerlijke reviews van andere gamers en deel je eigen mening.</p>
        <form class="zoek" action="games.php" role="search">
            <label class="sr" for="q">Zoek een game</label>
            <input id="q" name="q" type="search" placeholder="Zoek een game">
            <button class="knop">Zoeken</button>
        </form>
    </div>
    <?php if ($uitgelicht): ?>
        <a class="uitgelicht" href="game.php?id=<?= (int) $uitgelicht['id'] ?>">
            <img src="<?= e(afbeelding($uitgelicht['img'])) ?>" alt="">
            <span><strong><?= e($uitgelicht['naam']) ?></strong> Meest besproken, <?= aantal((int) $uitgelicht['aantal_reviews'], 'review', 'reviews') ?></span>
        </a>
    <?php endif; ?>
</section>

<section class="wrap blok">
    <div class="blok-kop"><h2>Veel besproken games</h2><a href="games.php">Alle games</a></div>
    <div class="raster raster-vier">
        <?php foreach ($populair as $game) { require 'includes/game-kaart.php'; } ?>
    </div>
</section>

<section class="wrap blok">
    <h2>Kies een genre</h2>
    <div class="genres">
        <?php foreach (categorieen() as $c): ?>
            <a href="games.php?categorie=<?= (int) $c['id'] ?>"><img src="<?= e(afbeelding($c['img'])) ?>" alt="" loading="lazy"><?= e($c['naam']) ?></a>
        <?php endforeach; ?>
    </div>
</section>

<section class="wrap blok">
    <h2>Laatste reviews</h2>
    <div class="citaten">
        <?php foreach ($reviews as $r): ?>
            <article>
                <h3><a href="game.php?id=<?= (int) $r['game_id'] ?>"><?= e($r['game']) ?></a></h3>
                <p><?= e($r['review']) ?></p>
                <p class="klein"><?= e(weergavenaam($r['naam'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require 'includes/footer.php';
