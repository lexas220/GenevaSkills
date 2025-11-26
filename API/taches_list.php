<?php

// 1. Inclure auth.php pour gérer le token et obtenir l'utilisateur
require_once __DIR__ . '/auth.php'; // auth.php inclut bd.php + CORS de base

header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

// 2. 🔐 Vérifier le token et obtenir l'utilisateur courant
$user    = requireUser($pdo);
$id_user = (int)$user['id_user'];

$sql = "
    SELECT 
        t.id_tache,
        t.titre,
        t.description,
        t.date_limite,
        t.etat,
        GROUP_CONCAT(c.nom ORDER BY c.nom SEPARATOR ', ') AS categories
    FROM tache t
    LEFT JOIN tache_categorie tc ON tc.id_tache = t.id_tache
    LEFT JOIN categorie c        ON c.id_cate   = tc.id_cate
    -- 3. CLAUSE CRUCIALE : FILTRER PAR L'UTILISATEUR COURANT
    WHERE t.id_user = :id_user
    GROUP BY t.id_tache, t.titre, t.description, t.date_limite, t.etat
    ORDER BY t.date_limite ASC
";

$stmt = $pdo->prepare($sql);
// 4. Exécuter en passant le paramètre id_user
$stmt->execute([':id_user' => $id_user]);

$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($taches);