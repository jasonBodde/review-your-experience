<?php
include 'modules/database.php';
global $pdo;
ob_start(); // resultaat opvangen en hieronder in de pagina tonen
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
$resultaat = ob_get_clean();
if ($resultaat === '' && !empty($errors)) {
    $resultaat = '<div class="alert alert-danger">' . implode('<br>', $errors) . '</div>';
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<?php include 'views/header.php'; ?>
<main class="text-center py-5 px-3">
    <h2>Contact</h2>
    <?php echo $resultaat; ?>
    <a href="contact.php" class="btn btn-primary mt-3">Terug naar contact</a>
</main>
<?php include 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
