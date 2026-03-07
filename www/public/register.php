<?php

require_once __DIR__ . '/../src/Validator.php';
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Auth.php';

if (Auth::check()) {
    header('Location: search.php');
    exit;
}

$errors = [];
$email = '';

// Cuando se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $errors['email'] = Validator::validateEmail($email);
    $errors['password'] = Validator::validatePassword($password);

    $errors = array_filter($errors); // Eliminar errores vacíos
    
    if (empty($errors)) {
        if (User::emailExists($email)) {
            $errors['email'] = "Este email ya está registrado.";
        } else {
            if (User::create($email, $password)) {
                header('Location: login.php');
                exit;
            } else {
                $errors['general'] = "Hubo un error al crear la cuenta.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - LSFoodFinder</title>
    <style>
        /* CSS ultra básico para separar un poco y poner los errores en rojo */
        body { font-family: sans-serif; max-width: 400px; margin: 2rem auto; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .5rem; font-weight: bold; }
        input { width: 100%; padding: .5rem; box-sizing: border-box; }
        .error { color: red; font-size: 0.85rem; display: block; margin-top: .25rem; }
        button { padding: 0.5rem 1rem; cursor: pointer; }
    </style>
</head>
<body>

    <h1>Registro</h1>

    <form action="register.php" method="POST">
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" autocomplete="email" value="<?= htmlspecialchars($email) ?>">
            
            <?php if (isset($errors['email'])): ?>
                <span class="error"><?= $errors['email'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password">
            
            <?php if (isset($errors['password'])): ?>
                <span class="error"><?= $errors['password'] ?></span>
            <?php endif; ?>
        </div>

        <button type="submit">Registrar</button>
    </form>

    <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>.</p>

</body>
</html>