<?php
/**
 * reviews.php ― 商品レビュー表示（XSS対策済み）
 */
require_once __DIR__ . '/../includes/config.php';

$itemId = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM reviews WHERE item_id = ? ORDER BY created_at DESC');
$stmt->execute([$itemId]);
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>レビュー ― Tsuchi-to-Hi</title>
</head>
<body>
    <h1>レビュー</h1>
    <?php foreach ($reviews as $review): ?>
        <div class="review">
            <p><strong><?= htmlspecialchars($review['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></p>
            <p><?= nl2br(htmlspecialchars($review['comment'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
