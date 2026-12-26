<?php
/**
 * withdraw-process.php ― 退会処理（CSRFトークン照合付き）
 */
session_start();
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: withdraw.php');
    exit;
}

// CSRF 対策：セッションのトークンと、送られてきたトークンが一致しなければ止める
$sent  = $_POST['csrf_token'] ?? '';
$saved = $_SESSION['csrf_token'] ?? '';
if (!is_string($sent) || $saved === '' || !hash_equals($saved, $sent)) {
    http_response_code(400);
    exit('不正なリクエストです');
}

// 会員を削除する（書いたレビューも一緒に消える）
$stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);

// セッションを消す
session_destroy();

echo '退会しました。';
