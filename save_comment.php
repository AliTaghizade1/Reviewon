<?php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
session_start();
require 'config/db.php';
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $siteId = $_POST['siteId'] ?? null;
    $url = $_POST['url'] ?? null;
    $selector = $_POST['selector'] ?? null;
    $deviceType = $_POST['deviceType'] ?? null;
    $content = $_POST['content'] ?? null;
    
    $parentCommentId = $_POST['parentCommentId'] ?? null;
    
    $offsetX = isset($_POST['offsetX']) ? $_POST['offsetX'] : 0;
    $offsetY = isset($_POST['offsetY']) ? $_POST['offsetY'] : 0;
    $authorId = $_SESSION['user_id'];
    
    // ✅ تغییر: اگر سلکتور خالی بود، مقدار پیش‌فرض 'body' را قرار بده
    if (empty($selector)) {
        $selector = 'body';
    }
    
    if (!is_string($siteId) || $siteId === '' || !is_string($content) || $content === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
        exit;
    }

    if (!user_can_access_site($pdo, $siteId, (string)$authorId, (string)($_SESSION['email'] ?? ''))) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden']);
        exit;
    }

    if ($parentCommentId === '') {
        $parentCommentId = null;
    }

    if ($parentCommentId !== null) {
        if (!is_string($parentCommentId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid parent comment']);
            exit;
        }

        $stmtParent = $pdo->prepare('SELECT 1 FROM comments WHERE id = ? AND site_id = ?');
        $stmtParent->execute([$parentCommentId, $siteId]);
        if ($stmtParent->fetchColumn() === false) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid parent comment']);
            exit;
        }
    }

    $commentId = uniqid();
    $stmt = $pdo->prepare("INSERT INTO comments (id, site_id, url, selector, device_type, content, offset_x, offset_y, author_id, parent_comment_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$commentId, $siteId, $url, $selector, $deviceType, $content, $offsetX, $offsetY, $authorId, $parentCommentId]);
    echo json_encode(['success' => true]);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
}
?>