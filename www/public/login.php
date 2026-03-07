<?php

require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Validator.php';
require_once __DIR__ . '/../src/User.php';

if (Auth::check()) {
    header('Location: search.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors['email'] = Validator::validateEmail($email);
    if ($password === '') {
        $errors['password'] = 'La contraseña es obligatoria.';
    }

    $errors = array_filter($errors);

    if (empty($errors)) {
        $userId = User::login($email, $password);
        if ($userId !== false) {
            Auth::loginUser($userId);
            header('Location: search.php');
            exit;
        } else {
            $errors['general'] = 'Email o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LSFoodFinder</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 400px;
            margin: 2rem auto;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: .5rem;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: .5rem;
            box-sizing: border-box;
        }
        .error {
            color: red;
            font-size: 0.85rem;
            display: block;
            margin-top: .25rem;
        }
        button {
            padding: 0.5rem 1rem;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <h1>Login</h1>

    <?php if (isset($errors['general'])): ?>
        <span class="error"><?= $errors['general'] ?></span>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" autocomplete="email" value="<?= htmlspecialchars($email) ?>">

            <?php if (isset($errors['email'])): ?>
                <span class="error"><?= $errors['email'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password">

            <?php if (isset($errors['password'])): ?>
                <span class="error"><?= $errors['password'] ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">Iniciar sesión</button>
    </form>

    <p>¿No tienes una cuenta? <a href="register.php">Regístrate aquí</a>.</p>

</body>
</html>