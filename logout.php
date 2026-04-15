<?php
header("Content-Type: application/json");
require_once "config/database.php";

// Get the token from the Authorization header
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? "";

if (!str_starts_with($authHeader, "Bearer ")) {
    http_response_code(401);
    echo json_encode(["error" => "No token provided"]);
    exit;
}

$token = substr($authHeader, 7);

// Save token to blacklist
$db = getDB();
$stmt = $db->prepare("INSERT INTO blacklisted_tokens (token) VALUES (?)");
$stmt->execute([$token]);

echo json_encode(["message" => "Logged out successfully"]);