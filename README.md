# Laravel 12.x / ドメイン駆動開発（DDD）

Laravel アプリケーションのドメイン駆動開発（DDD）アーキテクチャに基づいたアカウント管理機能が実装してみました。

## ディレクトリ構造

### アプリケーション

```
app/
├── Application/                # アプリケーション層
│   └── User/                       # パッケージ(ユーザー)
│       ├── Commands/                   # コマンド(入力)
│       ├── DTOs/                       # データ転送オブジェクト(出力)
│       └── Services/                   # アプリケーションサービス
│           └── UserApplicaitonService.php
│
├── Domain/                     # ドメイン層
│   └── User/                       # パッケージ(ユーザー)
│       ├── Entities/                   # エンティティ
│       ├── Factories/                  # ファクトリー
│       ├── Repositories/               # リポジトリ(インターフェース)
│       │   └── IUserRepository.php
│       ├── Services/                   # ドメインサービス
│       └── ValueObjects/               # バリューオブジェクト
│
├── Infrastructure/             # インフラストラクチャ層
│   ├── User/                       # パッケージ(ユーザー)
│   │   ├── ExternalApi/                # 外部API
│   │   ├── Models/                     # モデル
│   │   └── Repositories/               # リポジトリ(実装)
│   │       └── UserRepository.php
│   └── Utils/
│
├── Presentation/               # プレゼンテーション層
│   ├── Controllers/                # コントローラー
│   ├── Requests/                   # フォームリクエスト
│   └── Resources/                  # APIリソース
│
└── Providers/                  # DIコンテナ定義
    └── AppServiceProvider.php      # IUserRepository → UserRepository
```

### テストコード（Feature / Unit）

```
tests/
├── Feature/
│   └── Presentation/
│       └── Controllers/
│           └── API/
│               └── AccountControllerTest.php
├── Mocks/
│   └── Infrastructure/
│       └── User/
│           └── Repositories/
│               └── InMemoryUserRepository.php
└── Unit/
    ├── Applicaiton/
    │    └── User/
    │        └── Services/
    │            └── UserApplicaitonServiceTest.php
    ├── Domain/
    │    └── User/
    │        ├── Entities/
    │        │   └── UserTest.php
    │        └── ValueObjects/
    │            ├── EmailTest.php
    │            ├── PasswordTest.php
    │            ├── UserIdTest.php
    │            └── UserNameTest.php
    └── Infrastructure/
```

## アーキテクチャの説明

### Domain 層

-   **エンティティ**: ビジネスロジックを含むドメインモデル
-   **バリューオブジェクト**: 不変の値オブジェクト（Email, Password, UserId）
-   **ファクトリー**: エンティティを正しい状態で生成・再構築する
-   **リポジトリインターフェース**: データ永続化の抽象化

### Application 層

-   **アプリケーションサービス**: ユースケースを実装
-   **DTO**: レイヤー間のデータ転送オブジェクト

### Infrastructure 層

-   **リポジトリ実装**: データベースアクセスなどの技術的詳細

## 主な機能

1. **ユーザー登録**: メールアドレス、パスワード、名前でユーザーを作成
2. **ユーザー取得**: ID またはメールアドレスでユーザーを取得
3. **ユーザー更新**: 名前やメールアドレスを更新
4. **パスワード変更**: 現在のパスワードを検証して新しいパスワードに変更
5. **ユーザー削除**: アカウントを削除
6. **ユーザー一覧**: 全ユーザーの一覧を取得

## API エンドポイント

### POST `/api/accounts/register`

ユーザーを新規登録します。

**リクエストボディ:**

```json
{
    "email": "user@example.com",
    "password": "password123",
    "name": "John Doe"
}
```

### GET `/api/accounts`

全ユーザーの一覧を取得します。

### GET `/api/accounts/{id}`

指定した ID のユーザー情報を取得します。

### PUT `/api/accounts/{id}`

ユーザー情報を更新します。

### DELETE `/api/accounts/{id}`

ユーザーを削除します。

### POST `/api/accounts/password/change`

パスワードを変更します。

## 使用方法

### Docker コンテナの操作（Makefile + Sail）

1. `.env` ファイルを作成（初回のみ）:

```bash
make
```

※ `.env` が存在しない場合に `.env.example` をコピーします。既に存在する場合はスキップされます

2. コンテナをバックグラウンドで起動:

```bash
make up
```

3. マイグレーションを実行する:

```bash
make migrate
```

4. コンテナを停止・削除:

```bash
make down
```

5. その他よく使うコマンド:

```bash
make restart                      # 再起動
make logs                         # ログをフォロー
make ps                           # コンテナの状態確認
make artisan cmd="migrate"        # PHP Artisan コマンドを実行
make artisan cmd="migrate:fresh"  # マイグレーションをリフレッシュ
make migrate                      # マイグレーションを実行
make migrate:refresh              # DB再構築を実行 (php artisan migrate:refresh)
make shell                        # アプリケーションコンテナに接続
make test                         # Sail のテストコマンドを実行
make tinker                       # tinker を起動
make version                      # Laravel のバージョンを表示 (php artisan --version)
```

`Makefile` の内部では Laravel Sail (`./vendor/bin/sail`) を呼び出しています。  
環境変数はプロジェクト直下の`.env`が利用されます。

必要に応じて `SAIL` や `SAIL_ARGS` を上書きして追加オプションを付与できます  
（例: `SAIL_ARGS="--env-file .env.testing" make up`）。

## テスト

cURL を使用した API テスト例です。

```bash
# ユーザー登録
curl -X POST http://localhost/api/accounts/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"test@example.com","password":"password123","name":"Test User"}'

# ユーザー一覧取得
curl -H "Accept: application/json" http://localhost/api/accounts
```

## 注意事項

-   ユーザー ID は UUID を使用
-   パスワードは BCrypt でハッシュ化
-   メールアドレスの重複チェックあり
-   全てのドメインロジックは immutable なバリューオブジェクトを使用

以上
