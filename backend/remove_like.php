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
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

// Validate input
if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid or missing JSON input']);
    exit();
}

// Check if contentId and userId are provided
if (!isset($input['contentId']) || !isset($input['userId'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing contentId or userId']);
    exit();
}

$contentId = intval($input['contentId']);
$userId = intval($input['userId']);


// Prepare insert statement
$stmt = $conn->prepare("DELETE FROM likes WHERE content_id = ? AND user_id = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $conn->error]);
    exit();
}

$stmt->bind_param("ii", $contentId, $userId);

// Execute the delete statement
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Like removed']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Delete failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
