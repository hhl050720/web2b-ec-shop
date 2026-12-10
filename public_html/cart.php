<?php
/**
 * cart.php ― カート案内ページ（第15回で一覧に書き換える）
 */
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>カート ― Tsuchi-to-Hi</title>
</head>
<body>
    <h1>カート</h1>
    <p>カートの一覧は第15回で実装します。</p>
    <p><a href="items.php">商品一覧へ戻る</a></p>
</body>
</html>
