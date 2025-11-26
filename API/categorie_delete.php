<?php
require_once __DIR__ . '/auth.php'; // auth.php inclut bd.php et gère CORS

header('Content-Type: application/json; charset=utf-8');

// OPTIONS (préflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// On veut un POST (plus simple pour CORS et pour envoyer du JSON)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

// Vérifie le token
$user = requireUser($pdo);

// Récupère le JSON
$body = file_get_contents('php://input');
$data = json_decode($body, true);

// id_cate obligatoire
$id_cate = isset($data['id_cate']) ? (int)$data['id_cate'] : 0;

if (!$id_cate) {
    http_response_code(400);
    echo json_encode(['error' => "Paramètre 'id_cate' obligatoire"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Supprimer les liens tache <-> categorie
    $stmt = $pdo->prepare("DELETE FROM tache_categorie WHERE id_cate = :id_cate");
    $stmt->execute([':id_cate' => $id_cate]);

    // 2. Supprimer la catégorie
    $stmt = $pdo->prepare("DELETE FROM categorie WHERE id_cate = :id_cate");
    $stmt->execute([':id_cate' => $id_cate]);

    $pdo->commit();

    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur serveur',
        'details' => $e->getMessage(),
    ]);
}
