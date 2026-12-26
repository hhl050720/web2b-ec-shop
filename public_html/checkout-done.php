<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($orderId === false || $orderId === null) {
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare('SELECT total_price FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();
if (!$order) {
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>購入完了 ― Tsuchi-to-Hi</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header><a href="items.php">Tsuchi-to-Hi</a></header>
    <main>
        <h1>購入が完了しました</h1>
        <p>注文番号: <?= (int) $orderId ?></p>
        <p>合計金額: ¥<?= number_format($order['total_price']) ?></p>
        <p><a href="items.php">商品一覧へ</a></p>
    </main>
</body>
</html>
