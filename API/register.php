<?php
require_once __DIR__ . '/bd.php';  // ou bd.php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

$body = file_get_contents('php://input');
$data = json_decode($body, true);

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if ($email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Email et mot de passe sont obligatoires']);
    exit;
}

// vérifier si l'email existe déjà
$stmt = $pdo->prepare("SELECT id_user FROM utilisateur WHERE email = :email");
$stmt->execute([':email' => $email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'Email déjà utilisé']);
    exit;
}

// on hash le mot de passe MAIS on le stocke dans la colonne "password"
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO utilisateur (email, password)
    VALUES (:email, :password)
");
$stmt->execute([
    ':email'    => $email,
    ':password' => $passwordHash,
]);

$id_user = $pdo->lastInsertId();

// création du token comme avant
$token = bin2hex(random_bytes(32));
$expires = (new DateTime('+7 days'))->format('Y-m-d H:i:s');

$stmt = $pdo->prepare("
    INSERT INTO user_token (id_user, token, expires_at)
    VALUES (:id_user, :token, :expires_at)
");
$stmt->execute([
    ':id_user'    => $id_user,
    ':token'      => $token,
    ':expires_at' => $expires,
]);

http_response_code(201);
echo json_encode([
    'success' => true,
    'token'   => $token,
    'user'    => ['id_user' => $id_user, 'email' => $email],
]);
