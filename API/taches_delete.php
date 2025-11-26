<?php
require_once __DIR__ . '/auth.php'; // auth.php inclut déjà bd.php et gère CORS

// Réponse JSON
header('Content-Type: application/json; charset=utf-8');

// OPTIONS (préflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// On veut un vrai DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

// Vérifie le token / utilisateur
$user = requireUser($pdo);

// Récupération de l'id dans l'URL: ?id=123
$id_tache = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_tache) {
    http_response_code(400);
    echo json_encode(['error' => "Paramètre 'id' obligatoire"]);
    exit;
}

// Si tu as un id_user dans la table tache et que tu veux sécuriser :
// $stmt = $pdo->prepare("DELETE FROM tache WHERE id_tache = :id AND id_user = :id_user");
// $stmt->execute([':id' => $id_tache, ':id_user' => $user['id_user']]);

$stmt = $pdo->prepare("DELETE FROM tache WHERE id_tache = :id");
$stmt->execute([':id' => $id_tache]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Tâche non trouvée']);
    exit;
}

echo json_encode(['success' => true]);
