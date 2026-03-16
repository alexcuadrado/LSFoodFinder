<?php

include_once __DIR__ . '/../src/Auth.php';
include_once __DIR__ . '/../src/User.php';
include_once __DIR__ . '/../src/Recipe.php';
include_once __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;

Auth::requireLogin();

$recipes = [];
$searchTerm = '';
$hasSearched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::logoutUser();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $searchTerm = trim($_GET['search']);
    $hasSearched = true;
    $recipes = Recipe::search($searchTerm);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Recetas - Sabor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="search-page">
        <nav class="navbar">
            <a href="search.php" class="navbar-logo">Sabor</a>
            <ul class="navbar-links">
                <li><a href="search.php" class="active">Buscar</a></li>
                <li>
                    <form action="search.php" method="POST">
                        <button type="submit">Salir</button>
                    </form>
                </li>
            </ul>
        </nav>

        <header class="search-header">
            <h1>Descubre Recetas Deliciosas</h1>
            <form action="search.php" method="GET" class="search-bar">
                <input
                    type="text"
                    name="search"
                    placeholder="Buscar recetas..."
                    value="<?= htmlspecialchars($searchTerm) ?>"
                >
                <button type="submit">Buscar</button>
            </form>

            <?php if ($hasSearched): ?>
                <p>Resultados para: <?= htmlspecialchars($searchTerm) ?></p>
            <?php endif; ?>
        </header>

        <main class="recipes-container">
            <?php if ($hasSearched && empty($recipes)): ?>
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <h2>No se encontraron recetas</h2>
                    <p>Intenta con otra búsqueda</p>
                </div>
            <?php elseif (!empty($recipes)): ?>
                <div class="recipe-grid">
                    <?php foreach ($recipes as $recipe): ?>
                        <article class="recipe-card">
                            <div class="recipe-card-image">
                                <img src="<?= htmlspecialchars($recipe['image']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>">
                            </div>
                            <div class="recipe-card-content">
                                <h3 class="recipe-card-title"><?= htmlspecialchars($recipe['title']) ?></h3>
                                <form action="recipe.php" method="GET">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($recipe['id']) ?>">
                                    <button type="submit" class="btn btn-primary">Ver receta</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>