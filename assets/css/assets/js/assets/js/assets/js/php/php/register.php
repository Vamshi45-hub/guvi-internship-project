<?php
header('Content-Type: application/json');
require_once 'db.php';

$input = json_decode(file_get_contents('php://input'), true);

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$input['email']]);

if ($stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Email exists']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
if ($stmt->execute([$input['username'], $input['email'], password_hash($input['password'], PASSWORD_BCRYPT)])) {
    $mongoCollection->insertOne(['email' => $input['email'], 'age' => '', 'dob' => '', 'contact' => '']);
    echo json_encode(['status' => 'success', 'message' => 'Registered successfully']);
}
?>
