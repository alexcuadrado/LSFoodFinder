<?php

require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Recipe.php';

Auth::requireLogin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userId = (int) ($_SESSION['user_id'] ?? 0);
$recipeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['favorite_action'] ?? '';
    $postRecipeId = isset($_POST['recipe_id']) ? (int) $_POST['recipe_id'] : 0;
    $recipeTitleFromPost = trim($_POST['recipe_title'] ?? '');
    $recipeImageFromPost = trim($_POST['recipe_image'] ?? '');

    if ($postRecipeId > 0) {
        if ($action === 'add') {
            Recipe::addFavorite($userId, $postRecipeId, $recipeTitleFromPost, $recipeImageFromPost);
        }

        if ($action === 'remove') {
            Recipe::removeFavorite($userId, $postRecipeId);
        }
    }

    header('Location: recipe.php?id=' . $postRecipeId);
    exit;
}

if ($recipeId <= 0) {
    header('Location: search.php');
    exit;
}

$recipeDetails = Recipe::recipe($recipeId);
$isFavorite = Recipe::isFavorite($userId, $recipeId);

$recipeTitle = $recipeDetails['title'] ?? 'N/A';
$recipeImage = $recipeDetails['image'] ?? '';
$ingredients = $recipeDetails['extendedIngredients'] ?? [];
$instructions = $recipeDetails['instructions'] ?? 'No se encontraron instrucciones.';
$instructionSteps = $recipeDetails['analyzedInstructions'][0]['steps'] ?? [];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($recipeTitle) ?> - Sabor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="recipe-detail">
        <nav class="navbar">
            <a href="search.php" class="navbar-logo">Sabor</a>
            <ul class="navbar-links">
                <li><a href="search.php">Buscar</a></li>
                <li><a href="favorites.php">Favoritos</a></li>
                <li>
                    <form action="logout.php" method="POST">
                        <button type="submit">Salir</button>
                    </form>
                </li>
            </ul>
        </nav>

        <section class="recipe-hero" id="recipeHero">
            <img id="heroImage" src="<?= htmlspecialchars($recipeImage) ?>" alt="<?= htmlspecialchars($recipeTitle) ?>">
            <div class="recipe-hero-overlay">
                <h1 id="recipeTitle"><?= htmlspecialchars($recipeTitle) ?></h1>
            </div>
            <div class="recipe-actions">
                <form action="recipe.php?id=<?= (int) $recipeId ?>" method="POST">
                    <input type="hidden" name="favorite_action" value="<?= $isFavorite ? 'remove' : 'add' ?>">
                    <input type="hidden" name="recipe_id" value="<?= (int) $recipeId ?>">
                    <input type="hidden" name="recipe_title" value="<?= htmlspecialchars($recipeTitle) ?>">
                    <input type="hidden" name="recipe_image" value="<?= htmlspecialchars($recipeImage) ?>">
                    <button class="btn <?= $isFavorite ? 'favorited' : '' ?>" type="submit">
                        <?= $isFavorite ? 'Quitar de favoritos' : 'Añadir a favoritos' ?>
                    </button>
                </form>
            </div>
        </section>

        <section class="recipe-content">
            <aside class="ingredients-section">
                <h2>Ingredientes</h2>
                <ul class="ingredients-list" id="ingredientsList">
                    <?php if (!empty($ingredients)): ?>
                        <?php foreach ($ingredients as $ingredient): ?>
                            <li><?= htmlspecialchars($ingredient['original'] ?? '') ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No se encontraron ingredientes.</li>
                    <?php endif; ?>
                </ul>
            </aside>

            <article class="instructions-section">
                <h2>Instrucciones</h2>
                <div id="instructionsList">
                    <?php if (!empty($instructionSteps)): ?>
                        <?php foreach ($instructionSteps as $step): ?>
                            <div class="instruction-step">
                                <span class="step-number"><?= htmlspecialchars((string)($step['number'] ?? '')) ?></span>
                                <p class="step-content"><?= htmlspecialchars($step['step'] ?? '') ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="instruction-step">
                            <span class="step-number">1</span>
                            <p class="step-content"><?= $instructions ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        </section>
    </div>
</body>

</html>