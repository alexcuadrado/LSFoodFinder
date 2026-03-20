<?php

require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Recipe.php';

Auth::requireLogin();

$userId = (int) ($_SESSION['user_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $recipeId = isset($_POST['recipe_id']) ? (int) $_POST['recipe_id'] : 0;

    if ($action === 'remove' && $recipeId > 0) {
        Recipe::removeFavorite($userId, $recipeId);
    }

    header('Location: favorites.php');
    exit;
}

$favorites = Recipe::getUserFavorites($userId);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Favoritos - Sabor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="search-page">
        <nav class="navbar">
            <a href="search.php" class="navbar-logo">Sabor</a>
            <ul class="navbar-links" id="navLinks">
                <li><a href="search.php">Buscar</a></li>
                <li><a href="favorites.php" class="active">Favoritos</a></li>
                <li>
                    <form action="logout.php" method="POST">
                        <button type="submit">Salir</button>
                    </form>
                </li>
            </ul>
        </nav>

        <header class="favorites-header">
            <h1>Mis Recetas Favoritas</h1>
            <p>Tus recetas guardadas para cocinar cuando quieras</p>
        </header>

        <main class="recipes-container">
            <?php if (empty($favorites)): ?>
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                    </svg>
                    <h2>No tienes favoritos aún</h2>
                    <p>Explora recetas y guarda tus favoritas para verlas aquí</p>
                    <a href="search.php" class="btn btn-primary" style="display: inline-block; margin-top: 1rem; width: auto;">Buscar recetas</a>
                </div>
            <?php else: ?>
                <div class="recipe-grid">
                    <?php foreach ($favorites as $favorite): ?>
                        <article class="recipe-card">
                            <div class="recipe-card-image">
                                <img src="<?= htmlspecialchars($favorite['image']) ?>" alt="<?= htmlspecialchars($favorite['title']) ?>">

                                <form action="favorites.php" method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="recipe_id" value="<?= (int) $favorite['id'] ?>">
                                    <button class="delete-btn" type="submit" title="Eliminar de favoritos">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18"></path>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>

                                <form action="favorites.php" method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="recipe_id" value="<?= (int) $favorite['id'] ?>">
                                    <button class="favorite-btn active" type="submit" title="Quitar de favoritos">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            <div class="recipe-card-content">
                                <h3 class="recipe-card-title"><?= htmlspecialchars($favorite['title']) ?></h3>
                                <a href="recipe.php?id=<?= (int) $favorite['id'] ?>" class="btn btn-primary">Ver receta</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>

</html>
