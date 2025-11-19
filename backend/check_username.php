<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit();
}

require_once 'db_connect.php';


$data = json_decode(file_get_contents("php://input"), true); // Decode the JSON input

if (!isset($data['username'])) {
  echo json_encode(['exists' => false, 'error' => 'Username not provided']);
  exit;
}

$username = $data['username'];

$stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

// Return true if count is greater than 0, false otherwise
echo json_encode(['exists' => $count > 0]);
?>
