<?php
session_start();
require 'config/db.php';
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $commentId = $_POST['commentId'] ?? null;
    if (is_string($commentId) && $commentId !== '') {
        if (!user_can_access_comment($pdo, $commentId, (string)$_SESSION['user_id'], (string)($_SESSION['email'] ?? ''), true)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Forbidden']);
            exit;
        }

        // 1. حذف کامنت اصلی
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ? AND author_id = ?");
        $stmt->execute([$commentId, $_SESSION['user_id']]);
        
        // 2. حذف تمام ریپلای‌های مربوط به این کامنت
        $stmt = $pdo->prepare("DELETE FROM comments WHERE parent_comment_id = ?");
        $stmt->execute([$commentId]);
        
        echo json_encode(['success' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing comment ID']);
    }
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
}
?>