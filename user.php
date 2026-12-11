<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// ログインしていない人は、ログイン画面に戻します。
require_login();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>マイページ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>マイページ</h1>
        <p><?= h($_SESSION['name']) ?>さん（ID：<?= h($_SESSION['user_id']) ?>）としてログインしています。</p>
        <a href="logout.php">ログアウト</a>
    </div>
</body>
</html>
