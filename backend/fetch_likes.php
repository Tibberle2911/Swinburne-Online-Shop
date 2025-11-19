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

// Validate content_id
if (!isset($_GET['content_id']) || !is_numeric($_GET['content_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing content_id']);
    exit();
}

$contentId = intval($_GET['content_id']);

// Validate user_id
$userId = 0;
if (isset($_GET['user_id']) && is_numeric($_GET['user_id'])) {
    $userId = intval($_GET['user_id']);
}

// Get total likes for the content
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE content_id = ?");
$stmt->bind_param("i", $contentId);
$stmt->execute();
$result = $stmt->get_result();
$totalLikes = 0;

if ($row = $result->fetch_assoc()) {
    $totalLikes = (int)$row['total'];
}
$stmt->close();


$liked = false;
if ($userId > 0) {
    // Check if user liked this content
    $stmt = $conn->prepare("SELECT 1 FROM likes WHERE content_id = ? AND user_id = ? LIMIT 1");
    $stmt->bind_param("ii", $contentId, $userId);
    $stmt->execute();
    $stmt->store_result();
    $liked = $stmt->num_rows > 0;
    $stmt->close();
}

// Return the total likes and whether the user has liked this content
echo json_encode([
    'total_likes' => $totalLikes,
    'liked' => $liked,
]);

$conn->close();
?>
