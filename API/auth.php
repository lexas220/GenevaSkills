<?php
// ⚠ adapte le nom de fichier si besoin : db.php ou bd.php
require_once __DIR__ . '/bd.php'; // ou bd.php

// CORS commun (tu peux copier ça aussi dans tes autres fichiers API)
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function getAuthorizationHeader(): ?string {
    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        return $_SERVER['HTTP_AUTHORIZATION'];
    }
    if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }
    return null;
}

function getCurrentUser(PDO $pdo): ?array {
    $header = getAuthorizationHeader();
    if (!$header || !str_starts_with($header, 'Bearer ')) {
        return null;
    }

    $token = substr($header, 7); // après "Bearer "

    $sql = "
        SELECT u.*
        FROM user_token ut
        JOIN utilisateur u ON u.id_user = ut.id_user
        WHERE ut.token = :token
          AND ut.expires_at > NOW()
        LIMIT 1
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':token' => $token]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function requireUser(PDO $pdo): array {
    $user = getCurrentUser($pdo);
    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Non authentifié']);
        exit;
    }
    return $user;
}
