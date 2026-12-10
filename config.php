<?php
$server = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'projectfinal';
$connect = mysqli_connect($server, $user, $password, $dbname);
if (!$connect) {
    http_response_code(500);
    die('Database connection failed. Check the settings in config.php.');
}
mysqli_set_charset($connect, 'utf8mb4');
?>