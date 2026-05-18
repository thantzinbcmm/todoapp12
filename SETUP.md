<!-- SETUP.md -->
    1. Laravelプロジェクト作成済みであることを前提とします。
    2. composerでjwt-authパッケージをインストールします。
        composer require tymon/jwt-auth
    3. パッケージの公開とJWT秘密鍵作成を行います。
        php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
        php artisan jwt:secret
    4. .envのDB設定をMySQLに合わせて更新します。
    5. マイグレーションファイルを作成後、マイグレートします。
        php artisan migrate
    6. フロント側はresources/js/componentsディレクトリ以下にVueコンポーネントを追加し、Vue Routerをセットアップしてください。
    7. Axiosのbase URL設定やAuthorizationヘッダーの設定を行い、認証機能とAPI接続をテストしてください。
    8. 必要に応じてカテゴリ・タグ一覧API作成とフロント連携を実装してください。