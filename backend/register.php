<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db_connect.php';

// Decode JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
if (!isset($data['username'], $data['password'])) {
  echo json_encode(['success' => false, 'message' => 'Missing input']);
  exit;
}

$username = $data['username'];
$password = md5(trim($data['password']));

// Insert into users table
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);


if ($stmt->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>
