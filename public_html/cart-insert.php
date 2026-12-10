<?php
/**
 * cart-insert.php ― 商品をカートに1個追加する
 */
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('POSTで送信してください');
}

// CSRF照合
$sent  = $_POST['csrf_token'] ?? '';
$saved = $_SESSION['csrf_token'] ?? '';
if (!is_string($sent) || $saved === '' || !hash_equals($saved, $sent)) {
    http_response_code(400);
    exit('不正なリクエストです');
}

$itemId = (int) ($_POST['item_id'] ?? 0);
if ($itemId <= 0) {
    http_response_code(400);
    exit('商品が指定されていません');
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'INSERT INTO cart (user_id, item_id, quantity) VALUES (?, ?, 1)'
);
$stmt->execute([$userId, $itemId]);

$_SESSION['cart_message'] = 'カートに1個追加しました';
header('Location: item.php?id=' . $itemId);
exit;
