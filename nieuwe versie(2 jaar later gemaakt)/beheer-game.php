<?php
require 'includes/bootstrap.php';
require 'includes/uploads.php';
vereis_admin();

$id = (int) veld($_GET, 'id');
$game = ['naam' => '', 'beschrijving' => '', 'prijs' => '', 'catagorie_id' => 0, 'img' => ''];
if ($id && !($game = query('SELECT * FROM games WHERE id = ?', [$id])->fetch())) {
    meld('Deze game bestaat niet.', 'fout');
    ga_naar('beheer.php');
}
$categorieen = array_column(categorieen(), null, 'id');
$fouten = [];

if (is_verzonden()) {
    $oude_img = $game['img'];
    $game['naam'] = veld($_POST, 'naam');
    $game['beschrijving'] = str_replace("\r\n", "\n", veld($_POST, 'beschrijving'));
    $game['prijs'] = str_replace(',', '.', veld($_POST, 'prijs'));
    $game['catagorie_id'] = (int) veld($_POST, 'categorie');

    if ($game['naam'] === '' || mb_strlen($game['naam']) > MAX_TEKST) {
        $fouten['naam'] = 'Vul een naam in.';
    }
    if ($game['beschrijving'] === '' || mb_strlen($game['beschrijving']) > MAX_TEKST) {
        $fouten['beschrijving'] = 'Schrijf een beschrijving van maximaal ' . MAX_TEKST . ' tekens.';
    }
    if (!preg_match('/^\d{1,5}(\.\d{1,2})?$/D', $game['prijs'])) {
        $fouten['prijs'] = 'Vul een prijs in, bijvoorbeeld 19,99. Gebruik 0 voor gratis.';
    }
    if (!isset($categorieen[$game['catagorie_id']])) {
        $fouten['categorie'] = 'Kies een genre.';
    }
    $bestand = $_FILES['afbeelding'] ?? null;
    $heeft_bestand = $bestand && is_int($bestand['error']) && $bestand['error'] !== UPLOAD_ERR_NO_FILE;
    if (!$heeft_bestand && $oude_img === '') {
        $fouten['afbeelding'] = 'Kies een afbeelding.';
    }
    if (!$fouten && $heeft_bestand) {
        try {
            $game['img'] = bewaar_upload($bestand);
        } catch (RuntimeException $e) {
            $fouten['afbeelding'] = $e->getMessage();
        }
    }
    if (!$fouten) {
        $waarden = [$game['naam'], $categorieen[$game['catagorie_id']]['naam'], $game['beschrijving'], $game['prijs'], $game['img'], $game['catagorie_id']];
        if ($id) {
            query('UPDATE games SET naam = ?, genre = ?, beschrijving = ?, prijs = ?, img = ?, catagorie_id = ? WHERE id = ?', [...$waarden, $id]);
            if ($game['img'] !== $oude_img) {
                verwijder_upload($oude_img);
            }
        } else {
            query('INSERT INTO games (naam, genre, beschrijving, prijs, img, catagorie_id) VALUES (?, ?, ?, ?, ?, ?)', $waarden);
        }
        meld($game['naam'] . ' is opgeslagen.');
        ga_naar('beheer.php');
    }
}
$toon_fout = fn (string $v) => isset($fouten[$v]) ? '<p class="fout">' . e($fouten[$v]) . '</p>' : '';
$titel = $id ? 'Game bewerken' : 'Game toevoegen';
$actief = 'Beheer';
require 'includes/header.php';
?>
<section class="wrap smal pagina">
    <p class="kruimel"><a href="beheer.php">Beheer</a> / Games</p>
    <h1><?= $titel ?></h1>
    <form method="post" enctype="multipart/form-data" class="formulier">
        <?= csrf_veld() ?>
        <div><label for="naam">Naam</label><input id="naam" name="naam" maxlength="<?= MAX_TEKST ?>" value="<?= e($game['naam']) ?>" required><?= $toon_fout('naam') ?></div>
        <div><label for="categorie">Genre</label>
            <select id="categorie" name="categorie" required><option value="">Kies een genre</option>
                <?php foreach ($categorieen as $c): ?><option value="<?= (int) $c['id'] ?>"<?= (int) $c['id'] === (int) $game['catagorie_id'] ? ' selected' : '' ?>><?= e($c['naam']) ?></option><?php endforeach; ?>
            </select><?= $toon_fout('categorie') ?></div>
        <div><label for="prijs">Prijs in euro</label><input id="prijs" name="prijs" inputmode="decimal" value="<?= e(str_replace('.', ',', (string) $game['prijs'])) ?>" required><p class="klein">Gebruik 0 voor gratis</p><?= $toon_fout('prijs') ?></div>
        <div><label for="beschrijving">Beschrijving</label><textarea id="beschrijving" name="beschrijving" rows="5" maxlength="<?= MAX_TEKST ?>" data-teller="teller" required><?= e(trim($game['beschrijving'])) ?></textarea><p class="klein" id="teller"></p><?= $toon_fout('beschrijving') ?></div>
        <div><label for="afbeelding">Afbeelding</label>
            <?php if ($game['img']): ?><img class="voorbeeld" src="<?= e(afbeelding($game['img'])) ?>" alt="Huidige afbeelding"><?php endif; ?>
            <input id="afbeelding" name="afbeelding" type="file" accept="image/jpeg,image/png,image/webp,image/gif"<?= $game['img'] ? '' : ' required' ?>>
            <p class="klein">JPG, PNG, WebP of GIF tot 2 MB<?= $game['img'] ? '. Laat leeg om de huidige te houden' : '' ?></p><?= $toon_fout('afbeelding') ?></div>
        <p class="knoppen"><button class="knop">Opslaan</button><a class="knop knop-licht" href="beheer.php">Annuleren</a></p>
    </form>
</section>
<?php require 'includes/footer.php';
