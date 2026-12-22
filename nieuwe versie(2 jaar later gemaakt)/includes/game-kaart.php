<?php // Verwacht: $game (rij uit GAMES_SQL). ?>
<article class="kaart">
    <img src="<?= e(afbeelding($game['img'])) ?>" alt="" loading="lazy">
    <h3><a href="game.php?id=<?= (int) $game['id'] ?>"><?= e($game['naam']) ?></a></h3>
    <p class="kaart-info"><span><?= e($game['categorie']) ?></span><span><?= prijs($game['prijs']) ?></span></p>
    <p class="klein"><?= $game['aantal_reviews'] ? aantal((int) $game['aantal_reviews'], 'review', 'reviews') : 'Nog geen reviews' ?></p>
</article>
