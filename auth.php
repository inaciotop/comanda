<?php
declare(strict_types=1);
session_start();
function app_config(): array {
    $file = __DIR__ . '/config.php';
    if (!is_file($file)) { http_response_code(503); exit('Instalação pendente. Abra install.php.'); }
    return require $file;
}
function require_login(): void {
    if (empty($_SESSION['comanda_logged_in'])) {
        header('Location: login.php'); exit;
    }
}
