<?php
/**
 * withdraw.php ― 退会画面（CSRFトークン付き）
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// CSRF トークン：まだ無ければ、推測できないランダムな文字列を作ってセッションに預ける
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>退会 ― Tsuchi-to-Hi</title>
</head>
<body>
    <h1>退会する</h1>
    <p>本当に退会しますか？</p>
    <form action="withdraw-process.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <button type="submit" class="btn danger">退会する</button>
    </form>
</body>
</html>
