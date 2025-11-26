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

$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email LIMIT 1");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) { // <== ici
    http_response_code(401);
    echo json_encode(['error' => 'Identifiants invalides']);
    exit;
}

// création du token comme avant
$token = bin2hex(random_bytes(32));
$expires = (new DateTime('+7 days'))->format('Y-m-d H:i:s');

$stmt = $pdo->prepare("
    INSERT INTO user_token (id_user, token, expires_at)
    VALUES (:id_user, :token, :expires_at)
");
$stmt->execute([
    ':id_user'    => $user['id_user'],
    ':token'      => $token,
    ':expires_at' => $expires,
]);

echo json_encode([
    'success' => true,
    'token'   => $token,
    'user'    => ['id_user' => $user['id_user'], 'email' => $user['email']],
]);
