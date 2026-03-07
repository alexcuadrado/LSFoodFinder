<?php

require_once __DIR__ . '/../src/Database.php';

class User {
    public static function emailExists($email) {
        $db = Database::getInstance()->getConnection();

        $query = "SELECT user_id FROM Users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public static function create($email, $password) {
        $db = Database::getInstance()->getConnection();

        $query = "INSERT INTO Users (email, password) VALUES (:email, :password)";
        $stmt = $db->prepare($query);

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        return $stmt->execute();
    }

    public static function login($email, $password) {
        $db = Database::getInstance()->getConnection();

        $query = "SELECT user_id, password FROM Users WHERE email = :email LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        return (int) $user['user_id'];
    }

    public static function getById($userId) {
        $db = Database::getInstance()->getConnection();

        $query = "SELECT user_id, email FROM Users WHERE user_id = :user_id LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}