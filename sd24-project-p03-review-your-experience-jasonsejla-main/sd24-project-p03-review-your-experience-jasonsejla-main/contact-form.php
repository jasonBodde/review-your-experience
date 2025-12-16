<?php
include 'modules/database.php';
global $pdo;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["send"])) {
    $naam = filter_input(INPUT_POST, "naam", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $bericht = filter_input(INPUT_POST, "bericht", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Validatie
    $errors = [];

    if (empty(trim($naam))) {
        $errors["naam"] = "Vul je naam in.";
    }
    if (empty(trim($email)) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Vul een geldig e-mailadres in.";
    }
    if (empty(trim($bericht))) {
        $errors["bericht"] = "Vul een bericht in.";
    }

    // // Opslaan en verzenden als er geen fouten zijn
    //// \n wordt gebruikt om de gegevens in de e-mail op aparte regels te tonen
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contactberichten (naam, email, bericht) VALUES (:naam, :email, :bericht)");
            $stmt->bindParam(":naam", $naam);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":bericht", $bericht);
            $stmt->execute();

            // Verstuur ook e-mail
            $inhoud = "Naam: $naam\nEmail: $email\nBericht:\n$bericht";
            mail("info@jouwsite.nl", "Nieuw contactformulier", $inhoud);

            echo "<p>Bedankt! Je bericht is verzonden en opgeslagen.</p>";
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger">Fout bij opslaan: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
}
?>
