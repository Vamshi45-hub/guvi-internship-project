<?php
header('Content-Type: application/json');
require_once 'db.php';

$headers = getallheaders();
$token = $headers['Authorization'] ?? '';

$sessionData = $redis->get("session:$token");
if (!$sessionData) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$userData = json_decode($sessionData, true);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $profile = $mongoCollection->findOne(['email' => $userData['email']]);
    echo json_encode([
        'status' => 'success',
        'data' => [
            'email'   => $userData['email'],
            'age'     => $profile['age'] ?? '',
            'dob'     => $profile['dob'] ?? '',
            'contact' => $profile['contact'] ?? ''
        ]
    ]);
} else {
    $input = json_decode(file_get_contents('php://input'), true);
    $mongoCollection->updateOne(
        ['email' => $userData['email']],
        ['$set' => ['age' => $input['age'], 'dob' => $input['dob'], 'contact' => $input['contact']]],
        ['upsert' => true]
    );
    echo json_encode(['status' => 'success', 'message' => 'Profile updated']);
}
?>

