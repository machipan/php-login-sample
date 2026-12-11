<?php
// ログインしているかを確認します。
// $role を指定すると、その役割のユーザーだけがページを見られるようになります。
// 条件に合わない場合は、ログイン画面に戻します。
//
// 使い方（ページの一番上に書きます）
//   require_login();          // ログインしていれば誰でも見られるページ
//   require_login('admin');   // 管理者だけが見られるページ
function require_login(?string $role = null): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $logged_in = isset($_SESSION['user_id']);
    $role_ok   = $role === null || ($_SESSION['role'] ?? null) === $role;

    if (!$logged_in || !$role_ok) {
        header('Location: index.php');
        exit;
    }
}
