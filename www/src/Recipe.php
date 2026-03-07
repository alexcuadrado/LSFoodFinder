<?php

include_once __DIR__ . '/../vendor/autoload.php';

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
}