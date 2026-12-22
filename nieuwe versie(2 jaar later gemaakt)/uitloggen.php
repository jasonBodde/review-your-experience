<?php
require 'includes/bootstrap.php';

if (is_verzonden()) {
    session_regenerate_id(true);
    $_SESSION = [];
    meld('Je bent uitgelogd.');
}
ga_naar('index.php');
