<?php

include_once __DIR__ . '/../src/Auth.php';
include_once __DIR__ . '/../src/Recipe.php';

Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $recipeId = $_GET['id'];
    
    $recipeDetails = Recipe::recipe($recipeId);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipe</title>
    <h1><?= htmlspecialchars($recipeDetails['title'] ?? 'N/A') ?></h1>
    <img src="<?= htmlspecialchars($recipeDetails['image'] ?? '') ?>" alt="<?= htmlspecialchars($recipeDetails['title'] ?? '') ?>" width="200">
    <h2>Ingredientes</h2>
    <ul>
        <?php if (isset($recipeDetails['extendedIngredients'])): ?>
            <?php foreach ($recipeDetails['extendedIngredients'] as $ingredient): ?>
                <li><?= htmlspecialchars($ingredient['original'] ?? '') ?></li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No se encontraron ingredientes.</li>
        <?php endif; ?>
    </ul>
    <h2>Instrucciones</h2>
    <p><?= $recipeDetails['instructions'] ?? 'No se encontraron instrucciones.' ?></p>

    <form action="favorites.php" method="POST">
        <input type="hidden" name="recipe_id" value="<?= htmlspecialchars($recipeId) ?>">
        <button type="submit">Añadir a favoritos</button>
    </form>
</head>
<body>
    
</body>
</html>