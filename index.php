<?php
session_start();
require_once __DIR__ . '/db.php';

$err_msg = '';

// ログインボタンが押されたとき
if (isset($_POST['login'])) {
    $user_id  = $_POST['user_id'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($user_id === '' || $password === '') {
        $err_msg = 'ユーザーIDとパスワードを入力してください';
    } else {
        $pdo = db_connect();

        // ユーザーIDとパスワードが一致するユーザーを探します。
        // 「?」の部分に値を入れる書き方（プリペアドステートメント）で、SQLインジェクションを防いでいます。
        //
        // ※注意：このサンプルでは、わかりやすさを優先して、パスワードを平文（暗号化していない状態）で保存・照合しています。
        //   実際に公開するサービスでは使わないでください。
        //   本来は保存時に password_hash() でハッシュ化し、照合時に password_verify() を使います（README参照）。
        $stmt = $pdo->prepare('SELECT user_id, name, role FROM users WHERE user_id = ? AND password = ?');
        $stmt->execute([$user_id, $password]);
        $user = $stmt->fetch();

        if ($user !== false) {
            // ログインに成功したら、セッションIDを作り直します（セッション固定攻撃の対策）。
            session_regenerate_id(true);

            // ログインしたユーザーの情報をセッションに保存します。
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            // 役割（user / admin）に応じて、移動するページを分けます。
            header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'user.php'));
            exit;
        }
        $err_msg = 'ユーザーIDまたはパスワードが違います';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST" class="container">
        <h1>ログイン</h1>
        <?php if ($err_msg !== ''): ?>
            <p class="err"><?= h($err_msg) ?></p>
        <?php endif; ?>
        <label>ユーザーID<input type="text" name="user_id"></label>
        <label>パスワード<input type="password" id="password" name="password" maxlength="16"></label>
        <label class="show-pass"><input type="checkbox" id="show" onchange="togglePassword()">パスワードを表示</label>
        <input type="submit" name="login" value="ログイン">
    </form>
    <script>
    // チェックボックスに合わせて、パスワードの表示・非表示を切り替えます。
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = document.getElementById('show').checked ? 'text' : 'password';
    }
    </script>
</body>
</html>
