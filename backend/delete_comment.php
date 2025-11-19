<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");



if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'db_connect.php';

// Decode JSON input
$input = json_decode(file_get_contents("php://input"), true);

$commentId = isset($input['comment_id']) ? $input['comment_id'] : null; 
$userId = isset($input['user_id']) ? $input['user_id'] : null;

// Validate input
if (!$commentId || !$userId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit();
}

// Prepare and execute the delete statement
$stmt = $conn->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $commentId, $userId);


if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Comment deleted']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to delete comment']);
}

$stmt->close();
$conn->close();
?>
