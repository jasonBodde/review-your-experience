<?php
// Stelt een wachtwoord in voor een bestaand account. Alleen via de terminal:
//   php tools/wachtwoord.php game@admin.nl "nieuw wachtwoord"
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/includes/bootstrap.php';
[$_, $email, $wachtwoord] = $argv + [null, '', ''];
if ($email === '' || strlen($wachtwoord) < MIN_WACHTWOORD) {
    exit('Gebruik: php tools/wachtwoord.php <e-mail> <wachtwoord van minstens ' . MIN_WACHTWOORD . " tekens>\n");
}
$n = query('UPDATE users SET password = ? WHERE email = ?', [password_hash($wachtwoord, PASSWORD_DEFAULT), $email])->rowCount();
echo $n ? "Wachtwoord ingesteld voor $email.\n" : "Geen account gevonden met $email.\n";
