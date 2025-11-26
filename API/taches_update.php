<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

// 🔐 utilisateur courant
$user    = requireUser($pdo);
$id_user = (int)$user['id_user'];

$body = file_get_contents('php://input');
$data = json_decode($body, true);

$id_tache      = $data['id_tache'] ?? null;
$titre         = isset($data['titre']) ? trim($data['titre']) : null;
$description   = $data['description'] ?? null;
$date_limite   = $data['date_limite'] ?? null;
$etat          = $data['etat'] ?? null;
$categoriesStr = $data['categories'] ?? '';

if (!$id_tache) {
    http_response_code(400);
    echo json_encode(['error' => "Le champ 'id_tache' est obligatoire"]);
    exit;
}

if ($titre === null || $etat === null) {
    http_response_code(400);
    echo json_encode(['error' => "Les champs 'titre' et 'etat' sont obligatoires"]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1️⃣ UPDATE de la tâche, mais seulement si elle appartient à ce user
    $sql = "
        UPDATE tache
        SET titre = :titre,
            description = :description,
            date_limite = :date_limite,
            etat = :etat
        WHERE id_tache = :id_tache
          AND id_user  = :id_user
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titre'       => $titre,
        ':description' => $description,
        ':date_limite' => $date_limite,
        ':etat'        => $etat,
        ':id_tache'    => $id_tache,
        ':id_user'     => $id_user,
    ]);

    // Si aucune ligne modifiée → soit l'id n'existe pas, soit c'est la tâche de quelqu'un d'autre
    if ($stmt->rowCount() === 0) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode([
            'error' => "Tâche introuvable ou ne vous appartenant pas"
        ]);
        exit;
    }

    // 2️⃣ supprimer les liens existants
    $stmt = $pdo->prepare("DELETE FROM tache_categorie WHERE id_tache = :id_tache");
    $stmt->execute([':id_tache' => $id_tache]);

    // 3️⃣ recréer les liens selon les nouvelles catégories (propres à CE user)
    $categories = array_filter(array_map('trim', explode(',', $categoriesStr)));

    foreach ($categories as $catName) {
        if ($catName === '') continue;

        // a) chercher la catégorie pour cet utilisateur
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

        // b) si elle n'existe pas -> création pour ce user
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

        // c) lier tâche <-> catégorie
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

    echo json_encode(['success' => true]);
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode([
        'error'   => 'Erreur serveur',
        'details' => $e->getMessage()
    ]);
}
