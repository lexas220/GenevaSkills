<?php
require_once __DIR__ . '/auth.php'; // auth.php inclut bd.php et gère CORS

header('Content-Type: application/json; charset=utf-8');

// OPTIONS (préflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// On veut un vrai PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

// Vérifie le token
$user = requireUser($pdo);

// Récupère le JSON envoyé dans le body
$body = file_get_contents('php://input');
$data = json_decode($body, true);

$id_cate = isset($data['id_cate']) ? (int)$data['id_cate'] : 0;
$nom     = isset($data['nom']) ? trim($data['nom']) : '';

if (!$id_cate || $nom === '') {
    http_response_code(400);
    echo json_encode(['error' => "Champs 'id_cate' et 'nom' obligatoires"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE categorie SET nom = :nom WHERE id_cate = :id_cate");
    $stmt->execute([
        ':nom'     => $nom,
        ':id_cate' => $id_cate,
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Catégorie non trouvée ou pas modifiée']);
        exit;
    }

    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error'   => 'Erreur serveur',
        'details' => $e->getMessage(),
    ]);
}
