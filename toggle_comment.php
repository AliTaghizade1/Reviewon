<?php
session_start();
require 'config/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$commentId = $_POST['commentId'] ?? '';
$isResolved = $_POST['isResolved'] ?? null;

if (!is_string($commentId) || $commentId === '' || !in_array($isResolved, ['0', '1', 0, 1], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

try {
    if (!user_can_access_comment(
        $pdo,
        $commentId,
        (string)$_SESSION['user_id'],
        (string)($_SESSION['email'] ?? '')
    )) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden']);
        exit;
    }

    $stmt = $pdo->prepare('UPDATE comments SET is_resolved = ? WHERE id = ?');
    $stmt->execute([(int)$isResolved, $commentId]);

    echo json_encode(['success' => true, 'message' => 'Updated']);
} catch (PDOException $e) {
    error_log('toggle_comment: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not update comment.']);
}
