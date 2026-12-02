# 本番リリース後の Git / GitHub 運用ガイド（複数人開発対応）

---

## 1. 概要・ブランチ戦略

本番環境（`wkp3_app`）とテスト環境（`wkp3_dev`）の住み分けを行い、複数人での開発でも事故や競合（コンフリクト）を防ぐため、**GitHub フローをベースにした 2 本の固定ブランチ + 作業ブランチ運用** を推奨します。

```text
[ 本番環境（wkp3_app）]  ◀─── main ブランチ（常に本番公開可能な安定版）
                                 ▲
                          （Pull Request / マージ）
                                 │
[ テスト環境（wkp3_dev）] ◀─── develop ブランチ（テスト検証中の最新版）
                                 ▲
                          （Pull Request / マージ）
                                 │
[ 各開発者のローカルPC ] ─── feature/xxx ブランチ（作業ごとの一時ブランチ）
```

### ブランチの役割とサーバー対応

| ブランチ名 | 役割 | サーバー上の対応先 |
| :--- | :--- | :--- |
| `main` | **本番専用ブランチ**<br>常に本番で安全に動作するコードのみを保持。直接のプッシュは禁止し、テスト完了後の PR マージのみ。 | 本番環境<br>`/home/wkp/wkp3_app` |
| `develop` | **テスト・検証用ブランチ**<br>開発・修正を取りまとめてレビュー・動作確認を行う場所。 | テスト環境<br>`/home/wkp/wkp3_dev` |
| `feature/機能名` | **作業用一時ブランチ**<br>各開発者が個別の修正・機能追加・バグ修正を行うブランチ。作業完了後に削除。 | ローカル PC のみ（リモートに push して PR 作成） |

---

## 2. 日常の開発・修正フロー

### ステップ 1: ローカル PC で作業ブランチを作成して修正
1. 最新の `develop` を取得して作業ブランチを分岐作成します。
   ```powershell
   git switch develop
   git pull origin develop
   git switch -c feature/fix-banner   # 例: feature/バナー修正
   ```
2. コードを修正し、ローカルで動作確認後にコミット＆プッシュします。
   ```powershell
   git add .
   git commit -m "トップバナーの文言を修正"
   git push -u origin feature/fix-banner
   ```

### ステップ 2: テスト環境（wkp3_dev）へ反映・検証
1. GitHub 上で `develop` 宛てに **Pull Request (PR)** を作成します。
   - `base: develop` ◀ `compare: feature/fix-banner`
2. レビュー後、GitHub 上で PR をマージします（作業ブランチは削除）。
3. さくらサーバーのテスト環境（`wkp3_dev`）で最新コードを取得します。
   ```sh
   cd /home/wkp/wkp3_dev
   git pull origin develop
   php artisan view:clear    # 必要に応じてキャッシュクリアやマイグレーション
   ```
4. テスト用 URL（`https://wkp.co.jp/review/`）で表示や動作を検証します。

### ステップ 3: 本番環境（wkp3_app）へリリース
1. テストで問題がなければ、GitHub 上で `main` 宛てに **Pull Request (PR)** を作成します。
   - `base: main` ◀ `compare: develop`
2. PR をマージします（本番リリース確定）。
3. さくらサーバーの本番環境（`wkp3_app`）で最新コードを取得します。
   ```sh
   cd /home/wkp/wkp3_app
   git pull origin main
   php artisan config:clear
   php artisan view:clear
   ```

---

## 3. 複数人で安全に開発するための重要ルール

1. **`main` および `develop` への直接コミット・プッシュの禁止**
   - 必ず `feature/xxx` ブランチを作成して作業し、GitHub の Pull Request 経由でマージします。
   - **GitHub の設定推奨**: `Settings` → `Branches` → `Branch protection rules` で、`main` および `develop` に対して `Require a pull request before merging` を有効にすると誤送信を防げます。
2. **環境設定ファイル（`.env`）の Git 管理禁止**
   - 本番用（`wkp3_app/.env`）とテスト用（`wkp3_dev/.env`）で DB 接続先やメール設定、`APP_URL` が異なります。`.gitignore` に `.env` が含まれている状態を常に維持してください。
3. **サーバー上での直接コード編集の禁止**
   - サーバー上で直接ファイルを編集すると、次回 `git pull` 時に競合（コンフリクト）が発生します。
   - すべての修正は「ローカル PC で編集 → GitHub へプッシュ → サーバーで `git pull`」の流れを徹底します。
4. **作業前の最新化（競合防止）**
   - 新しい作業ブランチを切る前、およびプッシュする前には、必ず `git pull origin develop` を実行して最新のコードを取り込んでから作業します。

---

## 4. 初期セットアップ手順（本番リリース時に 1 度だけ実施）

### ローカル PC で `develop` ブランチを作成・プッシュ
```powershell
git switch main
git pull origin main
git switch -c develop
git push -u origin develop
```

### テストサーバー（wkp3_dev）を `develop` 追跡に変更
```sh
cd /home/wkp/wkp3_dev
git fetch origin
git switch develop
```
