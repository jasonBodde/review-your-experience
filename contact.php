<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contact.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<?php include 'views/header.php'; ?>

<main >
    <section class="contact">
    <section class="intro">
        <h2>Contact</h2>
        <p>Heb je vragen, opmerkingen of suggesties? Vul het formulier hieronder in en we nemen zo snel mogelijk contact met je op.</p>
    </section>

    <div class="d-flex justify-content-center">
      <div class="card bg-light p-4 mb-4" style="max-width:500px; width:100%; border-radius:1rem;">
        <form action="contact-form.php" method="post" class="contact-form">
            <label for="naam">Naam:</label>
            <input type="text" id="naam" name="naam" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="bericht">Bericht:</label>
            <textarea id="bericht" name="bericht" rows="5" required></textarea>

            <button type="submit" name="send" class="btn btn-primary">Verstuur</button>
        </form>
      </div>
    </div>

            <div class="contact-info">
                <img src="img/bedrijf_locatie.png" alt="Bedrijf Locatie">
                <div class="details">
                    <p><strong>Adres:</strong> Brasserskade 1, 2612 CA Delft</p>
                    <p><strong>Telefoonnummer:</strong> 06 1234567</p>
                    <p><strong>E-mail:</strong> info@gamecentrum.nl</p>
                </div>
            </div>
</main>
    <?php include 'views/footer.php'; ?>

<script src="js/main.js"></script>
</body>
</html>
