# 自作ゲーム「Who is that?」公式サイト・バグ報告ポータル

## 1. プロジェクト概要

自作ゲーム「Who is that?」のプレイヤー向け公式サイトおよびバグ報告・改善要望管理システムです。

プレイヤーがゲームの不具合や改善要望を送信すると、報告内容がデータベースに保存され、管理者にメールで通知されます。

管理者は専用の管理画面から報告を確認し、対応状況を管理できます。

**GitHub：**  
https://github.com/GC-28/who-is-that-support

## 2. 主な機能

### プレイヤー向け

- ゲーム公式ホームページ
- ゲーム紹介・画像・プレイ動画の掲載
- バグ報告フォーム
- 報告カテゴリーの選択
- 入力内容のバリデーション
- 報告送信完了画面
- 管理者へのメール通知

### 管理者向け

- 管理者ログイン・ログアウト
- バグ報告一覧表示
- 総報告数の集計
- 未対応件数の集計
- 対応済み件数の集計
- 報告の対応状況変更
- 報告の削除

## 3. 使用技術

| 技術 | 用途 |
|---|---|
| PHP 8.4 | サーバーサイド |
| Laravel 13 | Webアプリケーション |
| SQLite | データベース |
| HTML / CSS | 画面制作 |
| Blade | テンプレート |
| JavaScript | フロントエンド |
| Mailpit | 開発時のメール確認 |
| Git / GitHub | バージョン管理 |

## 4. データベース構成

### categories テーブル

報告カテゴリーを管理します。

- id
- name

### reports テーブル

プレイヤーから送信された報告を管理します。

- id
- category_id
- player_name
- title
- body
- status

カテゴリーと報告は1対多のリレーションです。

- Category：hasMany
- Report：belongsTo

## 5. セキュリティ対策

- Bladeの `{{ }}` によるHTMLエスケープ
- CSRF対策（@csrf）
- 入力値のバリデーション
- 管理画面のログイン認証
- 管理者専用ルートへの認証ミドルウェア
- `$fillable` による代入可能項目の制限
- `.env` をGit管理対象から除外

## 6. セットアップ方法

### ① リポジトリを取得

```bash
git clone https://github.com/GC-28/who-is-that-support.git
cd who-is-that-support
```

### ② Composerの依存関係をインストール

```bash
composer install
```

### ③ 環境設定ファイルを作成

Windows PowerShellの場合：

```powershell
Copy-Item .env.example .env
```

### ④ アプリケーションキーを生成

```bash
php artisan key:generate
```

### ⑤ SQLiteデータベースを準備

Windows PowerShellの場合：

```powershell
New-Item database/database.sqlite -ItemType File
```

### ⑥ データベースの作成と初期データ登録

```bash
php artisan migrate --seed
```

### ⑦ フロントエンドの依存関係をインストール

```bash
npm install
```

### ⑧ フロントエンドをビルド

```bash
npm run build
```

### ⑨ 開発サーバーを起動

```bash
php artisan serve
```

ブラウザでアクセス：

http://127.0.0.1:8000

## 7. 管理者アカウントの作成

初回利用時は、以下のコマンドでTinkerを起動します。

```bash
php artisan tinker
```

次のコードを実行して管理者アカウントを作成します。

```php
\App\Models\User::create([
    'name' => '管理者',
    'email' => 'admin@example.com',
    'password' => \Illuminate\Support\Facades\Hash::make('任意の強力なパスワード'),
]);
```

作成後、Tinkerを終了します。

```php
exit
```

管理者ログイン画面：

http://127.0.0.1:8000/admin/login

※パスワードは自分で設定してください。実際のパスワードをGitHubに登録しないでください。

## 8. メール通知について

開発環境ではMailpitを利用してメールを確認できます。

MailpitのSMTP設定例：

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Mailpitの画面：

http://localhost:8025

※Mailpitを起動してからメール送信をテストしてください。

## 9. 画面一覧

- ゲーム公式ホームページ
- バグ報告フォーム
- 報告送信完了画面
- 管理者ログイン画面
- 管理者ダッシュボード

## 10. 制作目的

自作ゲームの運営では、プレイヤーからの不具合報告や改善要望を効率よく管理することが重要です。

本システムでは、報告内容のデータベース保存、メール通知、管理画面での対応状況管理を実装しました。

ゲーム開発者がプレイヤーの意見を確認し、今後の修正や改善に活用できる仕組みを目指しています。