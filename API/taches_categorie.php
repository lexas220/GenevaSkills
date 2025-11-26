<?php
// Fichier : taches_categorie.php
require_once __DIR__ . '/auth.php'; // inclut bd.php + CORS de base

// ... gestion OPTIONS et Headers ...

// 1. 🔐 user courant
$user    = requireUser($pdo);
$id_user = (int)$user['id_user'];

$sql = "
    SELECT id_cate, nom
    FROM categorie
    -- 2. Le filtre est déjà là :
    WHERE id_user = :id_user
    ORDER BY nom ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id_user' => $id_user]);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($categories);