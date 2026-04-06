<?php
// ============================================
// save_alert.php — Save a drowsiness alert event
// Called via fetch() from script.js
// ============================================
require_once 'config.php';

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Accept JSON body
$input = json_decode(file_get_contents('php://input'), true);
$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO alerts (user_id) VALUES (?)");
$stmt->bind_param('i', $userId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Alert saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save alert']);
}

$stmt->close();
$conn->close();
?>
