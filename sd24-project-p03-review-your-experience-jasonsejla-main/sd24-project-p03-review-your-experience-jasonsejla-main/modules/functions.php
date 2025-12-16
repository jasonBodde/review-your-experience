<?php


function getCopyRight() {
    return "© game centrum - " . date("Y");
}

session_start();
echo "welkom " . $_SESSION['gebruiker'];

// plaats hieronder je functions