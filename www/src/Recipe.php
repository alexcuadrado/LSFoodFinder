<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/Database.php';

use GuzzleHttp\Client;

class Recipe {

    private static function getApiKey() {
        $envFilePath = __DIR__ . '/../.env';
        $env = file_exists($envFilePath) ? parse_ini_file($envFilePath) : [];

        return $env['SPOONACULAR_API_KEY'] ?? null;
    }

    public static function search($searchTerm) {
        $client = new Client();
        $response = $client->request('GET', 'https://api.spoonacular.com/recipes/complexSearch', [
            'query' => [
                'query' => $searchTerm,
                'number' => 10,
                'apiKey' => self::getApiKey()
            ]
        ]);
        return json_decode($response->getBody(), true)['results'] ?? [];
    }

    public static function recipe($id) {
        $client = new Client();
        $response = $client->request('GET', "https://api.spoonacular.com/recipes/{$id}/information", [
            'query' => [
                'apiKey' => self::getApiKey()
            ]
        ]);
        return json_decode($response->getBody(), true);
    }

    public static function addFavorite($userId, $recipeId, $title, $image) {
        $db = Database::getInstance()->getConnection();

        $insertRecipeQuery = "INSERT INTO Recipes (recipe_id, title, image)
                              VALUES (:recipe_id, :title, :image)
                              ON DUPLICATE KEY UPDATE
                                title = VALUES(title),
                                image = VALUES(image)";
        $insertRecipeStmt = $db->prepare($insertRecipeQuery);
        $insertRecipeStmt->bindParam(':recipe_id', $recipeId, PDO::PARAM_INT);
        $insertRecipeStmt->bindParam(':title', $title);
        $insertRecipeStmt->bindParam(':image', $image);
        $insertRecipeStmt->execute();

        $insertFavoriteQuery = "INSERT INTO UserFavorites (user_id, recipe_id)
                                VALUES (:user_id, :recipe_id)
                                ON DUPLICATE KEY UPDATE recipe_id = VALUES(recipe_id)";
        $insertFavoriteStmt = $db->prepare($insertFavoriteQuery);
        $insertFavoriteStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $insertFavoriteStmt->bindParam(':recipe_id', $recipeId, PDO::PARAM_INT);

        return $insertFavoriteStmt->execute();
    }

    public static function removeFavorite($userId, $recipeId) {
        $db = Database::getInstance()->getConnection();

        try {
            $db->beginTransaction();

            $deleteFavoriteQuery = "DELETE FROM UserFavorites WHERE user_id = :user_id AND recipe_id = :recipe_id";
            $deleteFavoriteStmt = $db->prepare($deleteFavoriteQuery);
            $deleteFavoriteStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $deleteFavoriteStmt->bindParam(':recipe_id', $recipeId, PDO::PARAM_INT);
            $favoriteDeleted = $deleteFavoriteStmt->execute();

            $deleteRecipeQuery = "DELETE FROM Recipes
                                  WHERE recipe_id = :recipe_id
                                    AND NOT EXISTS (
                                        SELECT 1
                                        FROM UserFavorites
                                        WHERE recipe_id = :recipe_id
                                    )";
            $deleteRecipeStmt = $db->prepare($deleteRecipeQuery);
            $deleteRecipeStmt->bindParam(':recipe_id', $recipeId, PDO::PARAM_INT);
            $deleteRecipeStmt->execute();

            $db->commit();
            return $favoriteDeleted;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            return false;
        }
    }

    public static function isFavorite($userId, $recipeId) {
        $db = Database::getInstance()->getConnection();

        $query = "SELECT 1 FROM UserFavorites WHERE user_id = :user_id AND recipe_id = :recipe_id LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':recipe_id', $recipeId, PDO::PARAM_INT);
        $stmt->execute();

        return (bool) $stmt->fetchColumn();
    }

    public static function getUserFavorites($userId) {
        $db = Database::getInstance()->getConnection();

        $query = "SELECT r.recipe_id AS id, r.title, r.image
                  FROM UserFavorites uf
                  INNER JOIN Recipes r ON r.recipe_id = uf.recipe_id
                  WHERE uf.user_id = :user_id
                  ORDER BY uf.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}