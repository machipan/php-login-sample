-- ログインシステムで使うテーブルとテストデータです。
-- ※注意：password 列には、パスワードを平文（暗号化していない状態）で保存しています。
--   実際に公開するサービスでは、password_hash() でハッシュ化した値を保存してください（列の長さは255文字にします）。

CREATE DATABASE IF NOT EXISTS login_sample CHARACTER SET utf8mb4;
USE login_sample;

-- ユーザーのテーブル
--   user_id  : ログインに使うID
--   name     : 画面に表示する名前
--   password : パスワード（平文）
--   role     : 役割（user = 一般ユーザー / admin = 管理者）
CREATE TABLE users (
    user_id  VARCHAR(20) PRIMARY KEY,
    name     VARCHAR(50) NOT NULL,
    password VARCHAR(16) NOT NULL,
    role     ENUM('user', 'admin') NOT NULL DEFAULT 'user'
);

-- テスト用のアカウント
INSERT INTO users (user_id, name, password, role) VALUES
    ('user01',  'テストユーザー', 'password1', 'user'),
    ('admin01', 'テスト管理者',   'password2', 'admin');
