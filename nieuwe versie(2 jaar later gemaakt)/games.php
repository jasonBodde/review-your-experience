<?php
require 'includes/bootstrap.php';

$categorieen = array_column(categorieen(), null, 'id');
$q = veld($_GET, 'q');
$categorie = $categorieen[(int) veld($_GET, 'categorie')] ?? null;
$sorteringen = [
    'naam' => ['Naam', 'g.naam'],
    'reviews' => ['Meeste reviews', 'aantal_reviews DESC, g.naam'],
    'prijs' => ['Laagste prijs', 'g.prijs, g.naam'],
];
$sorteer = isset($sorteringen[veld($_GET, 'sorteer')]) ? veld($_GET, 'sorteer') : 'naam';

$waar = [];
$params = [];
if ($q !== '') {
    $waar[] = 'g.naam LIKE ?';
    $params[] = '%' . addcslashes($q, '%_\\') . '%';
}
if ($categorie) {
    $waar[] = 'g.catagorie_id = ?';
    $params[] = $categorie['id'];
}
$games = query(GAMES_SQL . ($waar ? ' WHERE ' . implode(' AND ', $waar) : '') . ' ORDER BY ' . $sorteringen[$sorteer][1], $params)->fetchAll();

$titel = $categorie['naam'] ?? 'Games';
$actief = 'Games';
require 'includes/header.php';
?>
<section class="wrap pagina">
    <h1><?= e($categorie['naam'] ?? 'Alle games') ?></h1>
    <?php if ($categorie): ?><p class="lead"><?= e($categorie['beschrijving']) ?></p><?php endif; ?>

    <form class="filters" role="search">
        <div class="filter-zoek"><label for="q">Zoeken</label><input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Naam van een game"></div>
        <div><label for="categorie">Genre</label>
            <select id="categorie" name="categorie" data-autoverzend>
                <option value="">Alle genres</option>
                <?php foreach ($categorieen as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"<?= $c === $categorie ? ' selected' : '' ?>><?= e($c['naam']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div><label for="sorteer">Sorteren op</label>
            <select id="sorteer" name="sorteer" data-autoverzend>
                <?php foreach ($sorteringen as $sleutel => [$naam]): ?>
                    <option value="<?= $sleutel ?>"<?= $sleutel === $sorteer ? ' selected' : '' ?>><?= $naam ?></option>
                <?php endforeach; ?>
            </select></div>
        <button class="knop">Zoeken</button>
    </form>

    <?php if ($games): ?>
        <p class="klein" role="status"><?= aantal(count($games), 'game', 'games') ?></p>
        <div class="raster">
            <?php foreach ($games as $game) { require 'includes/game-kaart.php'; } ?>
        </div>
    <?php else: ?>
        <div class="leeg"><h2>Geen games gevonden</h2><p>Probeer een andere zoekterm of een ander genre.</p><a class="knop knop-licht" href="games.php">Toon alle games</a></div>
    <?php endif; ?>
</section>
<?php require 'includes/footer.php';
