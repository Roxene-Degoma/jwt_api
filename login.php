<?php
header("Content-Type: application/json");
require_once "config/database.php";
require_once "helpers/jwt_helper.php";

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['username']) || empty($data['password'])) {
    echo json_encode(["error" => "Username and password are required"]);
    exit;
}

$db = getDB();

// Find the user
$stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$data['username']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify password
if (!$user || !password_verify($data['password'], $user['password'])) {
    echo json_encode(["error" => "Invalid username or password"]);
    exit;
}

// Generate JWT token
$token = generateToken($user['id']);

echo json_encode([
    "message" => "Login successful",
    "token" => $token
]);