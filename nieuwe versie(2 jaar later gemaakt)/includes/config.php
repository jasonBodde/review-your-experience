<?php
// Databasegegevens. Overschrijf ze met omgevingsvariabelen als je de site online zet.
return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'name' => getenv('DB_NAME') ?: 'gamereview',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
];
