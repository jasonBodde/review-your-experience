<?php
// Wordt door elke pagina als eerste geladen: sessie, database en hulpfuncties.
declare(strict_types=1);

// Eigen sessienaam, zodat inloggen hier losstaat van de oude site.
session_name('gamecentrum');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

const MAX_TEKST = 255;                    // lengte van de tekstkolommen in de database
const MAX_UPLOAD = 2 * 1024 * 1024;       // 2 MB
const MIN_WACHTWOORD = 8;

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = require __DIR__ . '/config.php';
        try {
            $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(503);
            exit('<!doctype html><html lang="nl"><meta charset="utf-8"><title>Even niet bereikbaar</title>'
                . '<p>De database is niet bereikbaar. Controleer of MySQL draait en of <code>includes/config.php</code> klopt.</p></html>');
        }
    }
    return $pdo;
}

/** Voert een query uit met veilige parameters. */
function query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/** Maakt tekst veilig om in HTML te tonen. */
function e(mixed $tekst): string
{
    return htmlspecialchars((string) $tekst, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Leest een tekstveld uit $_POST of $_GET. Alles wat geen tekst is, wordt leeg. */
function veld(array $bron, string $naam): string
{
    return is_string($bron[$naam] ?? null) ? trim($bron[$naam]) : '';
}

function ga_naar(string $pagina): never
{
    header("Location: $pagina");
    exit;
}

// ---------- Meldingen ----------

function meld(string $tekst, string $soort = 'goed'): void
{
    $_SESSION['melding'] = ['tekst' => $tekst, 'soort' => $soort];
}

// ---------- Formulierbeveiliging (CSRF) ----------

function csrf_veld(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

/** Geeft true bij een geldig verzonden formulier. */
function is_verzonden(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], veld($_POST, 'csrf'))) {
        // Bij een te grote upload gooit PHP alle formuliervelden weg.
        $te_groot = !$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
        meld($te_groot ? 'Het bestand is te groot. Kies een afbeelding tot 2 MB.' : 'Je sessie was verlopen. Probeer het opnieuw.', 'fout');
        ga_naar(basename($_SERVER['SCRIPT_NAME']) . ($_GET ? '?' . http_build_query($_GET) : ''));
    }
    return true;
}

// ---------- Gebruikers ----------

function gebruiker(): ?array
{
    static $gebruiker = false;
    if ($gebruiker === false) {
        $id = $_SESSION['gebruiker_id'] ?? null;
        $gebruiker = $id ? (query('SELECT id, email, role, password FROM users WHERE id = ?', [$id])->fetch() ?: null) : null;
    }
    return $gebruiker;
}

function is_admin(): bool
{
    return (gebruiker()['role'] ?? '') === 'admin';
}

function vereis_login(): array
{
    if (!gebruiker()) {
        meld('Log eerst in om deze pagina te bekijken.', 'fout');
        ga_naar('login.php');
    }
    return gebruiker();
}

function vereis_admin(): void
{
    vereis_login();
    if (!is_admin()) {
        meld('Deze pagina is alleen voor beheerders.', 'fout');
        ga_naar('index.php');
    }
}

function wachtwoord_klopt(string $wachtwoord, string $hash): bool
{
    // De oude site zette speciale tekens om voordat het wachtwoord werd opgeslagen.
    // De tweede controle zorgt dat die bestaande accounts blijven werken.
    return password_verify($wachtwoord, $hash)
        || password_verify(trim((string) filter_var($wachtwoord, FILTER_SANITIZE_SPECIAL_CHARS)), $hash);
}

// ---------- Weergave ----------

/** Reviews zijn opgeslagen met een e-mailadres; toon alleen het deel voor de @. */
function weergavenaam(string $naam): string
{
    return explode('@', $naam)[0] ?: 'Anoniem';
}

function prijs(mixed $bedrag): string
{
    return (float) $bedrag > 0 ? '€ ' . number_format((float) $bedrag, 2, ',', '.') : 'Gratis';
}

function aantal(int $n, string $enkel, string $meer): string
{
    return $n . ' ' . ($n === 1 ? $enkel : $meer);
}

function afbeelding(string $pad): string
{
    return is_file(dirname(__DIR__) . '/' . $pad) ? $pad : 'assets/geen-afbeelding.svg';
}

function categorieen(): array
{
    return query('SELECT id, TRIM(genre) AS naam, beschrijving, img FROM catagorie ORDER BY genre')->fetchAll();
}

/** Basisquery voor games, inclusief categorienaam en aantal reviews. */
const GAMES_SQL = 'SELECT g.*, TRIM(c.genre) AS categorie,
        (SELECT COUNT(*) FROM reviews r WHERE r.game_id = g.id) AS aantal_reviews
    FROM games g JOIN catagorie c ON c.id = g.catagorie_id';
