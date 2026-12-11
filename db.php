<?php
// データベースに接続し、PDO オブジェクトを返します。
function db_connect(): PDO
{
    $config = require __DIR__ . '/config.php';
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";

    try {
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        // エラーの詳細は画面に出さず、サーバのログにだけ残します。
        error_log($e->getMessage());
        exit('データベースに接続できませんでした。');
    }
}

// 画面に出力する文字列をエスケープします（XSS 対策）。
function h(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
