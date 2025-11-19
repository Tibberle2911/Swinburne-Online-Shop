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

$commentId = isset($input['commentId']) ? $input['commentId'] : null; 
$userId = isset($input['userId']) ? $input['userId'] : null;
$newText = isset($input['text']) ? $input['text'] : null;

// Validate input
if (!$commentId || !$userId || !$newText) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit();
}

// Prepare and execute the update statement
$stmt = $conn->prepare("UPDATE comments SET text = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("sii", $newText, $commentId, $userId);


if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Comment updated']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to update comment']);
}

$stmt->close();
$conn->close();
?>
