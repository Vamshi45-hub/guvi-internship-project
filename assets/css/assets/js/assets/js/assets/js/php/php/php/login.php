<?php
header('Content-Type: application/json');
require_once 'db.php';

$input = json_decode(file_get_contents('php://input'), true);

$stmt = $pdo->prepare("SELECT id, email, password FROM users WHERE email = ?");
$stmt->execute([$input['email']]);
$user = $stmt->fetch();

if ($user && password_verify($input['password'], $user['password'])) {
    $token = bin2hex(random_bytes(32));
    $redis->setex("session:$token", 3600, json_encode(['user_id' => $user['id'], 'email' => $user['email']]));
    echo json_encode(['status' => 'success', 'token' => $token]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
}
?>

