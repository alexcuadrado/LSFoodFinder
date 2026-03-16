<?php

class Validator {

    public static function validateEmail($email) {
        if (empty($email)) {
            return "El campo email es obligatorio.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Debes introducir un email válido.";
        }
        return null;
    }

    public static function validatePassword($password) {
        if (empty($password)) {
            return "La contraseña es obligatoria.";
        }
        // Comprobamos la longitud mínima de 9 caracteres
        if (strlen($password) < 9) {
            return "La contraseña debe tener al menos 9 caracteres.";
        }
        // Comprobamos que tenga al menos una letra mayúscula
        if (!preg_match('/[A-Z]/', $password)) {
            return "La contraseña debe contener al menos una letra mayúscula.";
        }
        // Comprobamos que tenga al menos un número
        if (!preg_match('/[0-9]/', $password)) {
            return "La contraseña debe contener al menos un número.";
        }
        return null;
    }

    public static function validatePasswordConfirmation($password, $confirmPassword) {
        if (empty($confirmPassword)) {
            return "Debes confirmar la contraseña.";
        }
        if ($password !== $confirmPassword) {
            return "Las contraseñas no coinciden.";
        }
        return null;
    }
}