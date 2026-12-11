<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// 管理者（role が admin）としてログインしていない人は、ログイン画面に戻します。
// 一般ユーザーがURLを直接入力しても、このページは見られません。
require_login('admin');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理者ページ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>管理者ページ</h1>
        <p><?= h($_SESSION['name']) ?>さん（ID：<?= h($_SESSION['user_id']) ?>）として、管理者でログインしています。</p>
        <a href="logout.php">ログアウト</a>
    </div>
</body>
</html>
