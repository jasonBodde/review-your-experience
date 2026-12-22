<?php
include 'modules/database.php';

const EMAIL_REQUIRED = 'Vul je email in';
const PASSWORD_REQUIRED = 'Vul je wachtwoord in';

$errors = [];
$inputs = [];

if (isset($_POST['send'])) {
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS));

    if (empty($email)) {
        $errors['email'] = EMAIL_REQUIRED;
    } else {
        $inputs['email'] = $email;
    }

    if (empty($password)) {
        $errors['password'] = PASSWORD_REQUIRED;
    } else {
        $inputs['password'] = $password;
    }

    if (count($errors) === 0) {
        global $pdo;

        $hashedPassword = password_hash($inputs['password'], PASSWORD_DEFAULT);
        // Als het e-mailadres game@admin.nl is, maak admin, anders member
        if ($inputs['email'] === 'game@admin.nl') {
            $role = 'admin';
        } else {
            $role = 'member';
        }

        $stmt = $pdo->prepare('INSERT INTO users (email, password, role) VALUES (:email, :password, :role)');
        $stmt->bindValue(':email', $inputs['email']);
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':role', $role);
        $stmt->execute();

        header('Location: login.php');
        exit;
    }
}
?>

<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<div class="container mt-5">
    <h2>Registreren</h2>
    <form method="post" action="register.php">
        <div class="mb-3">
            <label for="email" class="form-label">E-mailadres</label>
            <input type="email" name="email" class="form-control" id="email"
                   value="<?php echo isset(
                       $inputs['email']) ? $inputs['email'] : ''; ?>">
            <div class="text-danger"><?php echo isset(
                    $errors['email']) ? $errors['email'] : ''; ?></div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Wachtwoord</label>
            <input type="password" name="password" class="form-control" id="password">
            <div class="text-danger"><?php echo isset(
                    $errors['password']) ? $errors['password'] : ''; ?></div>
        </div>
        <button type="submit" name="send" class="btn btn-primary">Registreer</button>
        <p class="mt-3">Heb je al een account? <a href="login.php">Log hier in</a>.</p>
    </form>
</div>
</body>
</html>
