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

// Decode JSON input
$input = json_decode(file_get_contents("php://input"), true);

// Extract and sanitize input
$contentId = isset($input['content_id']) ? intval($input['content_id']) : null;
$userId    = isset($input['user_id']) ? intval($input['user_id']) : null;
$username  = isset($input['username']) ? trim($input['username']) : null;
$text      = isset($input['text']) ? trim($input['text']) : null;

// Validate required fields
if (!$contentId || !$userId || !$username || !$text) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit();
}

// Prepare insert statement
$stmt = $conn->prepare("INSERT INTO comments (content_id, user_id, username, text) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Database prepare failed: ' . $conn->error]);
    exit();
}

$stmt->bind_param("iiss", $contentId, $userId, $username, $text);

// Execute the insert statement
if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Comment added',
        'comment' => [
            'id'       => $stmt->insert_id,
            'user_id'  => $userId,
            'username' => $username,
            'text'     => $text,
        ]
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to insert comment: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>