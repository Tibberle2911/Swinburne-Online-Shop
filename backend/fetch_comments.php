<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include 'db_connect.php';

// Check if content_id is provided and is a valid number
if (!isset($_GET['content_id']) || !is_numeric($_GET['content_id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Missing or invalid content_id parameter"]);
    exit();
}

$contentId = intval($_GET['content_id']);

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM comments WHERE content_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $contentId);

// Execute the statement and fetch results
if ($stmt->execute()) {
    $result = $stmt->get_result();
    $comments = [];

    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }

    echo json_encode($comments);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Database query failed"]);
}

$stmt->close();
$conn->close();
?>
