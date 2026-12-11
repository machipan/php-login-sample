# かんたんPHPログインシステム

PHPを始めたばかりの人でも、ログイン機能のしくみを理解して、自分で動かせることを目指したサンプルです。
ファイル数をしぼり、それぞれのファイルに日本語のコメントで説明を書いています。

## できること
- ユーザーIDとパスワードでログイン
- 一般ユーザー（user）と管理者（admin）で、表示するページを切り替え
- ログインしていない人や、権限のない人がページに入れないようにする
- ログアウト

## ⚠ 注意：パスワードを平文で保存しています
わかりやすさを優先して、**パスワードを暗号化せずに保存・照合しています。実際に公開するサービスでは使わないでください。**

本来は次のようにします。
- 保存するとき：`password_hash($password, PASSWORD_DEFAULT)` でハッシュ化する
- ログインするとき：ユーザーIDでユーザーを取得し、`password_verify($input, $user['password'])` で照合する

## ファイルの構成
| ファイル | 役割 |
|---|---|
| `index.php` | ログイン画面とログイン処理 |
| `user.php` | ログインした人が見られるページ |
| `admin.php` | 管理者だけが見られるページ |
| `auth.php` | ログインしているか・役割が合っているかを確認する関数 |
| `logout.php` | ログアウト処理 |
| `db.php` | データベースへの接続と、文字のエスケープ用の関数 |
| `config.sample.php` | 接続情報のサンプル（`config.php` にコピーして使う） |
| `schema.sql` | テーブルとテスト用アカウントを作るSQL |
| `style.css` | 見た目 |

## 使い方
1. `schema.sql` を MySQL / MariaDB で実行する
2. `config.sample.php` を `config.php` という名前でコピーし、接続情報を自分の環境に合わせて書き換える
3. PHP が動く Web サーバ（XAMPP、Apache など）にフォルダごと置いて、`index.php` を開く

テスト用アカウント（`schema.sql` に入っています）
| 役割 | ユーザーID | パスワード |
|---|---|---|
| 一般ユーザー | user01 | password1 |
| 管理者 | admin01 | password2 |

## 自分のページをログイン必須にするには
ページの一番上に、次のように書くだけです。

```php
<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
require_login();          // ログインしていれば誰でも見られる
// require_login('admin'); // 管理者だけが見られる
?>
```

## 入っている基本的な対策
- プリペアドステートメントで SQL インジェクションを防ぐ
- `htmlspecialchars()` で画面に出す文字をエスケープし、XSS を防ぐ
- ログイン直後に `session_regenerate_id()` でセッションIDを作り直す
- 接続情報を `config.php` に分け、GitHub に公開しない（`.gitignore`）
- 接続エラーの詳細を画面に出さない

## 使用技術
PHP（PDO）、MySQL / MariaDB、HTML、CSS、JavaScript
