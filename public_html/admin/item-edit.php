<?php
/**
 * admin/item-edit.php ― 商品編集
 */
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/upload_helper.php';

session_start();

// ① 認証：ログインしていなければ、ログイン画面へ戻す
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_error'] = '続けるにはログインが必要です';
    header('Location: ../login.php');
    exit;
}

// ② 認可：管理者でなければ、ここで止める（403）
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo 'このページにアクセスする権限がありません。<a href="../mypage.php">マイページへ戻る</a>';
    exit;
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    echo '商品が見つかりませんでした。<a href="item-list.php">一覧に戻る</a>';
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 初級：POST値取得＋バリデーション
    $name        = trim($_POST['name'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $stock       = trim($_POST['stock'] ?? '');
    $category    = trim($_POST['category'] ?? '');

    if ($name === '') {
        $errors[] = '商品名を入力してください';
    }
    if ($price === '' || !ctype_digit((string)$price)) {
        $errors[] = '価格は0以上の整数で入力してください';
    }
    if ($stock === '' || !ctype_digit((string)$stock)) {
        $errors[] = '在庫数は0以上の整数で入力してください';
    }

    $filename = $item['image']; // 未変更ならそのまま維持
    if (empty($errors)) {
        $uploadDir = __DIR__ . '/../uploads/items';
        $result = handleImageUpload($_FILES['image'] ?? [], $uploadDir);
        if (!$result['ok']) {
            $errors[] = $result['error'];
        } elseif ($result['filename'] !== null) {
            $filename = $result['filename'];
        }
    }

    if (empty($errors)) {
        // 初級：UPDATE（プレースホルダ＋WHERE id=?）
        $sql = 'UPDATE items
                SET name = :name, price = :price, description = :description,
                    stock = :stock, category = :category, image = :image
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'        => $name,
            ':price'       => (int)$price,
            ':description' => $description !== '' ? $description : null,
            ':stock'       => (int)$stock,
            ':category'    => $category !== '' ? $category : null,
            ':image'       => $filename,
            ':id'          => $id,
        ]);

        header('Location: item-list.php');
        exit;
    }

    $item = array_merge($item, compact('name', 'price', 'description', 'stock', 'category'));
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>商品編集 ― Tsuchi-to-Hi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header><a href="../index.php">Tsuchi-to-Hi</a></header>
    <main>
        <h1>商品編集</h1>

        <?php if ($errors): ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <p><label>商品名<br><input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>"></label></p>
            <p><label>価格（円）<br><input type="number" name="price" value="<?= htmlspecialchars($item['price']) ?>"></label></p>
            <p><label>在庫数<br><input type="number" name="stock" value="<?= htmlspecialchars($item['stock']) ?>"></label></p>
            <p><label>カテゴリ<br><input type="text" name="category" value="<?= htmlspecialchars($item['category'] ?? '') ?>"></label></p>
            <p><label>説明<br><textarea name="description" rows="4" cols="40"><?= htmlspecialchars($item['description'] ?? '') ?></textarea></label></p>
            <?php if ($item['image']): ?>
                <p><img src="../uploads/items/<?= htmlspecialchars($item['image']) ?>" style="max-width:160px;"></p>
            <?php endif; ?>
            <p><label>商品画像を変更（任意）<br><input type="file" name="image" accept="image/*"></label></p>
            <button type="submit">更新する</button>
        </form>
    </main>
</body>
</html>
