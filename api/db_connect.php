<?php
require_once 'env_loader.php';

// Cargar .env desde la raíz del proyecto (subir un nivel desde /api)
loadEnv(__DIR__ . '/../.env');

// Determinar el entorno
$environment = getenv('ENVIRONMENT') ?: 'local';

if ($environment === 'local') {
    $servername = getenv('DEV_DB_HOST');
    $port = getenv('DEV_DB_PORT');
    $username = getenv('DEV_DB_USER');
    $password = getenv('DEV_DB_PASSWORD');
    $dbname = getenv('DEV_DB_NAME');
} else {
    $servername = getenv('PROD_DB_HOST');
    $port = getenv('PROD_DB_PORT'); // Por si acaso producción usa puerto distinto
    $username = getenv('PROD_DB_USER');
    $password = getenv('PROD_DB_PASSWORD');
    $dbname = getenv('PROD_DB_NAME');
}

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname, $port ? (int) $port : 3306);

// Verificar conexión
if ($conn->connect_error) {
    if ($environment === 'local') {
        die("Connection failed: " . $conn->connect_error . " (Host: $servername, User: $username)");
    } else {
        die("Connection failed."); // Mensaje genérico en producción
    }
}
?>