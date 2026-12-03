<?php

$envPath = __DIR__ . '/../.env';
if (!file_exists($envPath)) {
    die("Le fichier .env est introuvable. Veuillez créer un fichier .env à la racine du projet.");
}   

$env = parse_ini_file($envPath);
$username = $env['DB_USERNAME'];
$password = $env['DB_PASSWORD'];
$host = $env['DB_HOST'];
$port = $env['DB_PORT'];
$database = $env['DB_DATABASE'];

try {
    $connexion = new PDO(
        "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $database . ";charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}