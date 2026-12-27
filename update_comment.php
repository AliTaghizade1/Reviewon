<?php
session_start();

require 'config/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $commentId = $_POST['commentId'] ?? '';
    $newContent = $_POST['content'] ?? '';

    if (!is_string($commentId) || $commentId === '' || !is_string($newContent) || $newContent === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing data']);
        exit;
    }

    if (!user_can_access_comment($pdo, $commentId, (string)$_SESSION['user_id'], (string)($_SESSION['email'] ?? ''), true)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden']);
        exit;
    }

    $stmt = $pdo->prepare('UPDATE comments SET content = ? WHERE id = ? AND author_id = ?');
    $stmt->execute([$newContent, $commentId, $_SESSION['user_id']]);
    echo json_encode(['success' => true]);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
}
?>