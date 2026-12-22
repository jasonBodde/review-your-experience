<?php
// Opslaan en opruimen van geüploade game-afbeeldingen.

/** Slaat de afbeelding op en geeft het pad terug. Gooit een RuntimeException met een leesbare melding als dat niet lukt. */
function bewaar_upload(array $bestand): string
{
    if (in_array($bestand['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $bestand['size'] > MAX_UPLOAD) {
        throw new RuntimeException('De afbeelding is te groot. Kies een bestand tot 2 MB.');
    }
    if ($bestand['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Het uploaden is niet gelukt. Probeer het opnieuw.');
    }
    // Kijk naar de inhoud, niet naar de bestandsnaam.
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    $info = @getimagesize($bestand['tmp_name']);
    if (!$info || !isset($types[$info[2]])) {
        throw new RuntimeException('Kies een afbeelding van het type JPG, PNG, WebP of GIF.');
    }
    $pad = 'img/uploads/' . bin2hex(random_bytes(16)) . '.' . $types[$info[2]];
    $doel = dirname(__DIR__) . '/' . $pad;
    if ((!is_dir(dirname($doel)) && !mkdir(dirname($doel), 0755, true)) || !move_uploaded_file($bestand['tmp_name'], $doel)) {
        throw new RuntimeException('De afbeelding kon niet worden opgeslagen.');
    }
    return $pad;
}

/** Verwijdert alleen bestanden die bewaar_upload() zelf heeft gemaakt. */
function verwijder_upload(string $pad): void
{
    $bestand = dirname(__DIR__) . '/' . $pad;
    if (preg_match('~^img/uploads/[a-f0-9]{32}\.(jpg|png|webp|gif)$~D', $pad) && is_file($bestand)) {
        unlink($bestand);
    }
}
