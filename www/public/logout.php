<?php

require_once __DIR__ . '/../src/Auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::logoutUser();
}

header('Location: login.php');
exit;
