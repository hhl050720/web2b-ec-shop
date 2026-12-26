<?php
/**
 * register-process.php ― 会員登録の処理（画面は出さない。最後は必ずどこかへ移動する）
 */
require_once __DIR__ . '/../includes/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['password_confirm'] ?? '';

$errors = [];

// 必須チェック
if ($name === '')     $errors['name']     = '氏名を入力してください';
if ($email === '')    $errors['email']    = 'メールアドレスを入力してください';
if ($password === '') $errors['password'] = 'パスワードを入力してください';

// メール形式チェック
if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'メールアドレスの形式が正しくありません';
}

// 中級：パスワード強度（8文字以上）
if ($password !== '' && strlen($password) < 8) {
    $errors['password'] = 'パスワードは8文字以上で入力してください';
}

// 中級：確認用と一致
if ($password !== $confirm) {
    $errors['password_confirm'] = 'パスワードが一致しません';
}

// 中級：メール重複チェック
if ($email !== '' && !isset($errors['email'])) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $errors['email'] = 'このメールアドレスはすでに登録されています';
    }
}

if ($errors) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_old'] = ['name' => $name, 'email' => $email];
    header('Location: register.php');
    exit;
}

// 登録：パスワードはハッシュ化してから保存する（元には戻せない）
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (email, password, name) VALUES (?, ?, ?)');
$stmt->execute([$email, $hash, $name]);

header('Location: register-done.php');
exit;
