<?php
session_start();
include 'modules/database.php';

const EMAIL_REQUIRED = 'Vul je email in';
const PASSWORD_REQUIRED = 'Vul je wachtwoord in';
const CREDENTIALS_INVALID = 'E-mailadres of wachtwoord is onjuist.';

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

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->bindValue(':email', $inputs['email']);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: profiel.php');
            }
            exit;
        } else {
            $errors['login'] = CREDENTIALS_INVALID;
        }
    }
}
?>

<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/thema.css">
</head>
<body>
<div class="container mt-5">
    <h2>Inloggen</h2>

    <?php if (!empty($errors['login'])): ?>
        <div class="alert alert-danger"><?php echo $errors['login']; ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <div class="mb-3">
            <label for="email" class="form-label">E-mailadres</label>
            <input type="email" name="email" class="form-control" id="email"
                   value="<?php echo isset($inputs['email']) ? $inputs['email'] : ''; ?>">
            <div class="text-danger"><?php echo isset($errors['email']) ? $errors['email'] : ''; ?></div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Wachtwoord</label>
            <input type="password" name="password" class="form-control" id="password">
            <div class="text-danger"><?php echo isset($errors['password']) ? $errors['password'] : ''; ?></div>
        </div>
        <button type="submit" name="send" class="btn btn-primary">Inloggen</button>
        <p class="mt-3">Nog geen account? <a href="register.php">Registreer hier</a>.</p>
    </form>
</div>
</body>
</html>
