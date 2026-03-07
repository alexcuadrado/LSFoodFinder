<?php

include_once __DIR__ . '/../src/Auth.php';
include_once __DIR__ . '/../src/User.php';
include_once __DIR__ . '/../src/Recipe.php';
include_once __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;

Auth::requireLogin();

$recipes = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::logoutUser();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $searchTerm = trim($_GET['search']);
    $recipes = Recipe::search($searchTerm);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
</head>
<body>
    <h1>Search</h1>
    <form action="search.php" method="POST">
        <button type="submit">Cerrar sesion</button>
    </form>

    <form action="search.php" method="GET">
        <input type="text" name="search" placeholder="Buscar...">
        <button type="submit">Buscar</button>
    </form>
    <p></p>Resultados para: <?= htmlspecialchars($_GET['search'] ?? '') ?></p>
    <ul>
        <?php foreach ($recipes as $recipe): ?>
            <li><?= htmlspecialchars($recipe['title']) ?></li>
            <img src="<?= htmlspecialchars($recipe['image']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>" width="100">
            <form action="recipe.php" method="GET">
                <input type="hidden" name="id" value="<?= htmlspecialchars($recipe['id']) ?>">
                <button type="submit">Ver receta</button>
            </form>
        <?php endforeach; ?>
    </ul>
</body>
</html>