<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'db_connect.php';

// Decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

$username = isset($data['username']) ? $data['username'] : '';
$password = isset($data['password']) ? $data['password'] : '';

// Validate input
if (empty($username) && empty($password)) {
    http_response_code(400);
    echo json_encode(["error" => "Missing username or password"]);
    exit();
}

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($user = $result->fetch_assoc()) {
    // Verify password
    if ($user['password'] === md5($password)) {
        echo json_encode([
            "message" => "Login successful",
            "token" => base64_encode($username),
            "username" => $username,
            "userId" => (int)$user['id']
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Incorrect password"]);
    }
} else {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
}

$conn->close();
?>
