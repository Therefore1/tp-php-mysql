<?php
$hote = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$utilisateur = getenv('DB_USER') ?: 'root';
$motDePasse = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO("mysql:host=$hote;port=$port;dbname=tp_annuaire;charset=utf8mb4", $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Connexion impossible. Vérifiez le service MySQL et importez base.sql.');
}
