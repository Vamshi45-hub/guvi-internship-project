<?php
require_once __DIR__ . '/../vendor/autoload.php';

$pdo = new PDO("mysql:host=127.0.0.1;dbname=guvi_db;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);

$redis = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => '127.0.0.1',
    'port'   => 6379,
]);

$mongoClient = new MongoDB\Client("mongodb://127.0.0.1:27017");
$mongoCollection = $mongoClient->selectDatabase('guvi_db')->selectCollection('profiles');
?>

