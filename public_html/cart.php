<?php
/**
 * cart.php ― カート一覧（更新・削除付き）
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = (int) $_SESSION['user_id'];
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->prepare(
    'SELECT cart.id, cart.quantity, items.name, items.price
     FROM cart JOIN items ON cart.item_id = items.id
     WHERE cart.user_id = ? ORDER BY cart.id'
);
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cartItems as $row) {
    $subtotal = (int) $row['price'] * (int) $row['quantity'];
    $total += $subtotal;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>カート ― Tsuchi-to-Hi</title>
</head>
<body>
    <h1>カート</h1>
    <?php if (empty($cartItems)): ?>
        <p>カートは空です</p>
    <?php else: ?>
        <table>
            <tr><th>商品名</th><th>単価</th><th>数量</th><th>小計</th><th>操作</th></tr>
            <?php foreach ($cartItems as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= number_format($row['price']) ?>円</td>
                <td>
                    <form action="cart-update.php" method="post">
                        <input type="hidden" name="cart_id" value="<?= (int) $row['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <input type="number" name="quantity" min="1" value="<?= (int) $row['quantity'] ?>" required>
                        <button>更新</button>
                    </form>
                </td>
                <td><?= number_format((int)$row['price'] * (int)$row['quantity']) ?>円</td>
                <td>
                    <form action="cart-delete.php" method="post">
                        <input type="hidden" name="cart_id" value="<?= (int) $row['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <button>削除</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p>合計: <?= number_format($total) ?>円</p>
        <p><a href="checkout.php">購入確認へ進む</a></p>
    <?php endif; ?>
    <p><a href="items.php">商品一覧へ戻る</a></p>
</body>
</html>
