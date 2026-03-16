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
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    $errors['email'] = Validator::validateEmail($email);
    $errors['password'] = Validator::validatePassword($password);
    $errors['confirmPassword'] = Validator::validatePasswordConfirmation($password, $confirmPassword);

    $errors = array_filter($errors); // Eliminar errores vacíos

    if (empty($errors)) {
        if (User::emailExists($email)) {
            $errors['email'] = "Este email ya está registrado.";
        } else {
            if (empty($errors)) {
                if (User::create($email, $password)) {
                    $userId = User::login($email, $password);
                    if ($userId !== false) {
                        Auth::loginUser($userId);
                        header('Location: search.php');
                        exit;
                    } else {
                        $errors['general'] = 'Email o contraseña incorrectos.';
                    }
                } else {
                    $errors['general'] = "Hubo un error al crear la cuenta.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Sabor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-decoration">
            <h1>Sabor</h1>
            <p>Descubre, guarda y cocina tus recetas favoritas. Tu recetario digital personalizado.</p>
        </div>
        <div class="auth-form-section">
            <form class="auth-form" action="register.php" method="POST">
                <h2>Crear cuenta</h2>
                <p>Ingresa tus datos para registrarte</p>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input <?php if (isset($errors['email']) || isset($errors['general'])): ?> class="error" <?php endif; ?>
                        type="email" id="email" name="email" autocomplete="email" placeholder="tu@email.com" value="<?= htmlspecialchars($email) ?>" required>
                    <?php if (isset($errors['email']) || isset($errors['general'])): ?>
                        <span class="error-message"><?= $errors['email'] ?? $errors['general'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="password-wrapper">
                        <input <?php if (isset($errors['password']) || isset($errors['general'])): ?> class="error" <?php endif; ?>
                            type="password" id="password" name="password" autocomplete="new-password" placeholder="Mínimo 9 caracteres" required minlength="9">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error-message"><?= $errors['password'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirmar contraseña</label>
                    <div class="password-wrapper">
                        <input <?php if (isset($errors['confirmPassword'])): ?> class="error" <?php endif; ?>
                            type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password" placeholder="Repite tu contraseña" required minlength="9">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <?php if (isset($errors['confirmPassword'])): ?>
                        <span class="error-message"><?= $errors['confirmPassword'] ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Registrarse</button>

                <p class="auth-link">
                    ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>