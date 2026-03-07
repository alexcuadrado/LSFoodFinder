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
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sabor</title>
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
            <form action="login.php" method="POST" class="auth-form" id="loginForm">
                <h2>Iniciar sesión</h2>
                <p>Ingresa tus credenciales para continuar</p>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Correo electrónico</label>

                    <input <?php if (isset($errors['email']) || isset($errors['general'])): ?> class="error" <?php endif; ?>
                        type="email" id="email" name="email"
                        placeholder="tu@email.com" autocomplete="email"
                        value="<?= htmlspecialchars($email) ?>" required>

                    <?php if (isset($errors['email']) || isset($errors['general'])): ?>
                        <span class="error-message"><?= $errors['email'] ?? $errors['general'] ?></span>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Contraseña</label>

                    <div class="password-wrapper">
                        <input <?php if (isset($errors['email']) || isset($errors['general'])): ?> class="error" <?php endif; ?>
                            type="password" id="password" name="password"
                            placeholder="Tu contraseña" autocomplete="current-password"
                            required>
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

                <button type="submit" class="btn btn-primary">Iniciar sesión</button>

                <p class="auth-link">
                    ¿No tienes cuenta? <a href="register.php">Registrarse</a>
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