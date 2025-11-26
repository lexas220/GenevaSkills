<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}


// ⚠️ adapte ces valeurs à ta config
$host = "hhad.myd.infomaniak.com";          // ou l'IP du serveur
$db   = "hhad_ict_2504_expert";         // nom de ta base
$user = "hhad_ict2504exp";           // utilisateur MySQL
$pass = 'k2&8b58$IP$zYp';  // mot de passe

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Erreur de connexion à la base"
    ]);
    exit;
}
