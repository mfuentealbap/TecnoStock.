<?php
declare(strict_types=1);

$dbHost = 'localhost';
$dbName = 'tecnostock';
$dbUser = 'root';
$dbPass = ''; // Ajustar según la configuración local de MySQL.

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        $options
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con MySQL. Verifica config.php y que MySQL esté iniciado.');
}
