<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
(new AuthController())->logout();
header('Location: ' . BASE_URL . '/index.php');
exit;
