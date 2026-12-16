# さくらサーバー本番環境リリース手順書

本書は、テスト環境（`/home/wkp/wkp3_dev`）で動作検証が完了した Laravel アプリケーション（`wkp3`）を、さくらインターネットのサーバー上で本番環境（`/home/wkp/wkp3_app`）として安全にリリースするための詳細手順書です。

---

## 1. 全体構成とリリース概要

### サーバー構成

```text
/home/wkp/
├── composer.phar          # Composer 実行ファイル
├── review.htpasswd        # テスト環境用 Basic 認証ファイル
│
├── wkp3_dev/              # 【テスト環境】アプリ本体（develop ブランチ）
│   └── public/
│
├── wkp3_app/              # 【本番環境】アプリ本体（main ブランチ）
│   ├── .env               # 本番専用設定ファイル
│   └── public/            # 本番 Web 公開ディレクトリ
│
└── www/                   # さくら標準の公開ディレクトリ（リネーム不可・コンパネ設定は / のまま）
    ├── .htaccess          # /app/ への内部転送（リライト）設定を記述
    ├── app                # 本番公開用シンボリックリンク（-> /home/wkp/wkp3_app/public）
    └── review             # テスト公開用シンボリックリンク（-> /home/wkp/wkp3_dev/public）
```

### リリースの主な流れ
1. **事前準備・バックアップ**（現行本番ファイル & 現行本番 DB）
2. **ローカル作業**（Git コミット確認・Vite ビルド作成）
3. **本番環境の構築（`/home/wkp/wkp3_app`）**
   - GitHub から `main` ブランチを新規 clone
   - 本番用 `.env` の設定 & `APP_KEY` 生成
   - Composer 依存ライブラリのインストール
   - ビルド成果物（`public/build`）の SFTP 転送
   - ディレクトリ権限設定 & ストレージリンク作成
4. **データベースの準備・移行**
5. **本番公開の切り替え**（`www/app` シンボリックリンク作成 & `www/.htaccess` 内部転送設定）
6. **リリース後の動作確認**
7. **リリース後の Git ブランチ初期設定（`develop` 作成）**

---

## 2. 事前準備・バックアップ（重要）

作業前に、万が一のロールバック（切り戻し）に備えて現行本番環境の完全バックアップを取得します。

### 2-1. 現行ファイルのバックアップ（SSH）
SSH でサーバーに接続し、現行の公開ディレクトリ `www` を退避・コピーします。

```sh
cd /home/wkp
# 既存のバックアップがないか確認
ls -ld www_backup_*

# 日時を付けて現行 www を丸ごとコピー退避
cp -R www www_backup_`date +%Y%m%d_%H%M%S`
```

### 2-2. 現行本番データベースのバックアップ
phpMyAdmin または SSH の `mysqldump` を使用して、現行本番 DB のエクスポート（構造＋データ）を取得し、安全なローカル PC 等に保存してください。

---

## 3. ローカル作業（Vite ビルド作成）

本番用の CSS/JS 成果物をローカル PC で作成します。

### 3-1. ローカルコードと Git 状態の確認
PowerShell で最新の `main` ブランチであることを確認します。

```powershell
cd C:\laragon\www\work\wkp\wkp3
git status
git rev-parse HEAD
```

### 3-2. Node.js 24 で本番用ビルドを実行
Node.js 24 を使用してビルドを実行します。

```powershell
$env:Path = "C:\laragon\bin\nodejs\node-v24;$env:Path"
node -v   # v24 系であることを確認
npm ci
npm run build
```
ビルド完了後、`C:\laragon\www\work\wkp\wkp3\public\build` に `manifest.json` と `assets/` が生成されていることを確認します。

---

## 4. 本番環境の設置（SSH 作業）

### 4-1. 本番用ディレクトリの clone
サーバー上で GitHub の `main` ブランチから新規に `wkp3_app` を取得します。

```sh
cd /home/wkp
# 既存の wkp3_app がないことを確認
ls -ld wkp3_app

# main ブランチを取得
git clone -b main https://github.com/Ichipro19/wkp3.git wkp3_app
cd /home/wkp/wkp3_app
git rev-parse HEAD   # ローカルとコミット ID が一致することを確認
```

### 4-2. 本番用 `.env` の作成と設定
`.env.example` から本番用 `.env` を作成し、編集します。

```sh
cp .env.example .env
vi .env   # またはお好みのエディタ
```

#### 本番用 `.env` の必須設定項目
```dotenv
APP_NAME=WhizKidProject
APP_ENV=production
APP_KEY=                # 後の手順で key:generate します
APP_DEBUG=false
APP_URL=https://wkp.co.jp
APP_TIMEZONE=Asia/Tokyo
APP_LOCALE=ja
APP_FALLBACK_LOCALE=ja

LOG_CHANNEL=daily
LOG_LEVEL=error

# 本番用データベース設定
DB_CONNECTION=mysql
DB_HOST=127.0.0.1       # さくらの MySQL サーバーホスト名
DB_PORT=3306
DB_DATABASE=本番用DB名
DB_USERNAME=本番用DBユーザー名
DB_PASSWORD=本番用DBパスワード

# メール設定（実送信用 SMTP）
MAIL_MAILER=smtp
MAIL_HOST=さくらのメールサーバー名（または利用SMTPサーバー）
MAIL_PORT=587
MAIL_USERNAME=メールユーザー名
MAIL_PASSWORD=メールパスワード
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@wkp.co.jp
MAIL_FROM_NAME="WhizKidProject"

# 注文・LP 固有設定
ORDER_FROM_ADDRESS=info@wkp.co.jp
ORDER_FROM_NAME=ワークパック
ORDER_BCC_ADDRESS=     # 必要に応じて設定（空欄なら BCC なし）
SAMPLE_CAMPAIGN_RECIPIENT=担当者受信メールアドレス
```

### 4-3. 依存ライブラリのインストール & APP_KEY 生成
```sh
cd /home/wkp/wkp3_app

# 本番用 Composer インストール（最適化オプション付き）
php /home/wkp/composer.phar install --no-dev --optimize-autoloader

# 本番専用の APP_KEY を生成（初回のみ）
php artisan key:generate

# プラットフォーム要件のチェック
php /home/wkp/composer.phar check-platform-reqs --no-dev
```

### 4-4. ビルド成果物の転送（SFTP）
ローカルでビルドした `public\build` を本番環境へアップロードします。

- **転送元（PC）**: `C:\laragon\www\work\wkp\wkp3\public\build`
- **転送先（サーバー）**: `/home/wkp/wkp3_app/public/build`

転送後、サーバー上で確認します。
```sh
ls -la /home/wkp/wkp3_app/public/build
ls -la /home/wkp/wkp3_app/public/build/assets
```

### 4-5. 権限設定 & ストレージリンク作成
```sh
cd /home/wkp/wkp3_app

# ストレージおよびキャッシュディレクトリの書き込み権限確認
chmod -R 775 storage bootstrap/cache

# 公開ストレージへのシンボリックリンク作成
php artisan storage:link
```

---

## 5. データベースのマイグレーション & キャッシュ作成

### 5-1. マイグレーションの実行
本番 DB のバックアップが取れていることを確認した上で、マイグレーションを実行します。

```sh
cd /home/wkp/wkp3_app

# マイグレーション状況の確認
php artisan migrate:status

# マイグレーション実行（本番フラグ付き）
php artisan migrate --force
```

※テスト環境と同様にデータをインポートする必要がある場合は、phpMyAdmin 等で業務データ（商品データ、会員データ等）を取り込み、件数・文字コードを確認します。

### 5-2. 本番用キャッシュの生成
本番稼働時のパフォーマンス向上のため、各種設定・ルーティング・ビューのキャッシュを生成します。

```sh
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 6. 本番公開の切り替え

さくらインターネットの仕様上、`/home/wkp/www` 自体はリネーム・削除ができず、またコントロールパネルで公開フォルダを `/app` に変更すると内部リダイレクトループ（500 エラー）が発生します。
そのため、**コントロールパネルの Web 公開フォルダは `/` のまま維持し、`www/app` へのシンボリックリンク作成と `www/.htaccess` の内部転送（リライト）** によって本番切り替えを行います。

### 6-1. 本番用シンボリックリンクの作成と `.htaccess` のバックアップ（SSH）

```sh
cd /home/wkp

# 1. www 配下に本番用（wkp3_app/public）へのシンボリックリンクを作成
ln -s /home/wkp/wkp3_app/public /home/wkp/www/app
ls -ld /home/wkp/www/app

# 2. 現行の www/.htaccess をバックアップ
cp /home/wkp/www/.htaccess /home/wkp/www_htaccess_backup
```

### 6-2. `/home/wkp/www/.htaccess` の設定変更

`/home/wkp/www/.htaccess` を編集し、`www` ありへの統一リダイレクトを維持しつつ、`/.well-known/`・`/review`・`/app` 以外のリクエストを `/app/` へ内部転送するように設定します。
また、旧サイト用の PHP 実行設定（`Action myphp-script` / `AddHandler`）はコメントアウトします。

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On

    # www ありへ統一
    RewriteCond %{REQUEST_URI} !^/robots.txt$
    RewriteCond %{REQUEST_URI} !^/404error.html$
    RewriteCond %{HTTP_HOST} !^www\. [NC]
    RewriteCond %{HTTP:X-SAKURA-FORWARDED-FOR} ^$
    RewriteRule ^(.*)$ https://www.wkp.co.jp/$1 [R=301,L]

    # 除外対象（SSL更新・テスト環境・ループ防止の /app 自身）
    RewriteCond %{REQUEST_URI} !^/\.well-known/
    RewriteCond %{REQUEST_URI} !^/review(/|$)
    RewriteCond %{REQUEST_URI} !^/app(/|$)

    # それ以外をすべて /app/ へ内部転送（URLは変わらない）
    RewriteRule ^(.*)$ /app/$1 [L]
</IfModule>

# 旧サイト用のPHP設定はコメントアウト
# Action myphp-script /bin/php.cgi
# AddHandler myphp-script .php .html
```

---

## 7. リリース後の動作検証チェックリスト

ブラウザ（シークレットウィンドウ推奨）で `https://wkp.co.jp/` にアクセスし、以下を順に確認します。

- [ ] **トップページ（`/`）**
  - デザイン・レイアウト崩れがないこと（CSS / JS の読み込み確認）
  - ヘッダー文言が「名刺印刷・封筒印刷／宅配袋・A4プリンタ帳票カット紙・チェーンストア統一伝票／HP更新」となっていること
  - 価格改定の古いお知らせが消えていること
  - フッターに不要な支払方法欄（#aboutpay）が表示されていないこと
- [ ] **各商品ページ**
  - 名刺印刷（`/meishi.html`）: メール注文モーダル、バナーリンク、送料説明（全国一律￥370・6箱まで）
  - 封筒印刷（`/futou.html`）
  - チェーンストア統一伝票（`/chainstoretoitsu.html`）: 見出し文言
  - A4プリンタ帳票（`/multi.html`）: 画像クリック時のモーダルポップアップ拡大
  - 宅配袋（`/takuhai.html`）: カゴ追加ボタンの表示・動作
  - 消耗品一覧（`/order.html`）
- [ ] **ショッピングカート・注文フロー**
  - 商品詳細および一覧からの「かご追加」
  - 数量変更・削除
  - お客様情報入力 → 確認画面 → 注文完了画面
  - 注文完了メール（自動返信 & 管理者通知）の受信確認
- [ ] **名刺サンプル無料作成キャンペーン（`/lp.html`）**
  - フォーム入力・デザイン選択・画像/ロゴ添付
  - 確認画面（プレビュー表示確認） → 送信完了
  - 担当者通知メール（添付ファイル付き）および申込者宛自動返信メールの受信確認
- [ ] **管理画面（`/admin/holidays`）**
  - ログイン、休業日設定の登録・更新・削除
- [ ] **テスト環境（`https://wkp.co.jp/review/`）**
  - Basic 認証が正常に要求され、テスト環境が動作し続けていること
- [ ] **ログの確認**
  - `/home/wkp/wkp3_app/storage/logs/` にエラーが出力されていないこと

---

## 8. 万が一のロールバック（切り戻し）手順

予期せぬ重大な不具合が発生した場合は、バックアップしておいた `.htaccess` を元に戻すことで即座に旧環境へ切り戻せます。

```sh
cd /home/wkp

# 1. バックアップから現行の www/.htaccess を復元
cp /home/wkp/www_htaccess_backup /home/wkp/www/.htaccess

# 2. データベースの復旧（必要に応じてバックアップからインポート）
```

---

## 9. リリース完了後の Git ブランチ初期設定

本番リリース完了後、今後の複数人開発・テスト運用に向け、`docs/git-workflow.md` に基づいて `develop` ブランチを作成・設定します。

### ローカル PC（PowerShell）
```powershell
cd C:\laragon\www\work\wkp\wkp3
git switch main
git pull origin main
git switch -c develop
git push -u origin develop
```

### テストサーバー（SSH: `/home/wkp/wkp3_dev`）
```sh
cd /home/wkp/wkp3_dev
git fetch origin
git switch develop
git pull origin develop
```

これで、以後の日々の修正は `develop`（テスト環境）、本番リリース時は `main`（本番環境）へのマージという安全な 2 ブランチ運用が確立されます。
