<?php
header("Content-Type: application/json");
require_once "config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

// Check if fields are provided
if (empty($data['username']) || empty($data['password'])) {
    echo json_encode(["error" => "Username and password are required"]);
    exit;
}

$db = getDB();

// Check if username already exists
$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$data['username']]);

if ($stmt->fetch()) {
    echo json_encode(["error" => "Username already exists"]);
    exit;
}

// Hash the password before saving
$hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

// Insert user
$stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->execute([$data['username'], $hashedPassword]);

echo json_encode(["message" => "User registered successfully"]);