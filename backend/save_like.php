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
if (!$input || !isset($input['contentId']) || !isset($input['userId'])) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Missing contentId or userId',
        'received_post' => $_POST,
        'raw_input' => $inputJSON
    ]);
    exit();
}

$contentId = intval($input['contentId']);
$userId = intval($input['userId']);


// Prepare insert statement
$stmt = $conn->prepare("INSERT INTO likes (content_id, user_id) VALUES (?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    exit();
}

$stmt->bind_param("ii", $contentId, $userId);


// Execute the insert statement
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Liked']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Insert failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
