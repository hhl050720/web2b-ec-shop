<?php
session_start();

// ガード：ログインしていなければ、ログイン画面へ戻す
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_error'] = '続けるにはログインが必要です';
    header('Location: login.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? 'ユーザー';
$userRole = $_SESSION['user_role'] ?? 'member';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>マイページ</title>
</head>
<body>
    <h1>マイページ</h1>

    <p>
        <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?> さん、
        ログインしました。
    </p>

    <p>会員種別：<?= $userRole === 'admin' ? '管理者' : '一般会員' ?></p>

    <?php if ($userRole === 'admin'): ?>
        <p><a href="admin/item-list.php">商品管理へ</a></p>
    <?php endif; ?>

    <p>ログインに成功しました。</p>

    <a href="logout.php">ログアウト</a>
</body>
</html>
