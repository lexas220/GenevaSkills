<?php
require_once __DIR__ . '/auth.php'; // CORS + bd.php + requireUser()

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

// 🔐 user courant
$user    = requireUser($pdo);
$id_user = (int)$user['id_user'];

$body = file_get_contents('php://input');
$data = json_decode($body, true);

$titre         = isset($data['titre']) ? trim($data['titre']) : null;
$description   = $data['description'] ?? null;
$date_limite   = $data['date_limite'] ?? null;
$etat          = $data['etat'] ?? 'en cours';
$categoriesStr = $data['categories'] ?? '';   // string "Perso, École" par ex.

if (!$titre) {
    http_response_code(400);
    echo json_encode(['error' => "Le champ 'titre' est obligatoire"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1️⃣ INSERT dans tache, liée à l'utilisateur
    $sql = "
        INSERT INTO tache (id_user, titre, description, date_limite, etat)
        VALUES (:id_user, :titre, :description, :date_limite, :etat)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_user'     => $id_user,
        ':titre'       => $titre,
        ':description' => $description,
        ':date_limite' => $date_limite,
        ':etat'        => $etat,
    ]);

    $id_tache = (int)$pdo->lastInsertId();

    // 2️⃣ GESTION DES CATEGORIES (propres à CE user)
    $categories = array_filter(array_map('trim', explode(',', $categoriesStr)));

    foreach ($categories as $catName) {
        if ($catName === '') continue;

        // a) chercher la catégorie POUR CET UTILISATEUR
        $stmt = $pdo->prepare("
            SELECT id_cate 
            FROM categorie 
            WHERE id_user = :id_user AND nom = :nom
            LIMIT 1
        ");
        $stmt->execute([
            ':id_user' => $id_user,
            ':nom'     => $catName,
        ]);
        $id_cate = $stmt->fetchColumn();

        // b) si elle n'existe pas -> on la crée (pour cet user)
        if (!$id_cate) {
            $stmt = $pdo->prepare("
                INSERT INTO categorie (id_user, nom)
                VALUES (:id_user, :nom)
            ");
            $stmt->execute([
                ':id_user' => $id_user,
                ':nom'     => $catName,
            ]);
            $id_cate = (int)$pdo->lastInsertId();
        }

        // c) lier tache <-> categorie
        $stmt = $pdo->prepare("
            INSERT IGNORE INTO tache_categorie (id_tache, id_cate)
            VALUES (:id_tache, :id_cate)
        ");
        $stmt->execute([
            ':id_tache' => $id_tache,
            ':id_cate'  => $id_cate,
        ]);
    }

    $pdo->commit();

    echo json_encode(['success' => true, 'id_tache' => $id_tache]);
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode([
        'error'   => 'Erreur serveur',
        'details' => $e->getMessage(),
    ]);
}
