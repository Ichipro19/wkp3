<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>二段階認証 - 管理画面</title>
    <link rel="stylesheet" href="{{ asset('css/admin-holidays.css') }}">
</head>
<body class="login-page">
<header class="admin-header">
    <div class="admin-brand"><img src="{{ asset('img/admin-logo.gif') }}" alt="WKP System Manager"></div>
</header>
<main class="admin-main login-main">
    <div class="login-card">
        @if (session('status'))
            <p class="status-message">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <p role="alert">{{ $errors->first() }}</p>
        @endif
        <form class="login-form" method="post" action="{{ route('login.two_factor.verify') }}">
            @csrf
            <fieldset>
                <legend>二段階認証コードの入力</legend>
                <p class="two-factor-desc">
                    登録メールアドレス（<strong>{{ $maskedEmail }}</strong>）に送信された6桁の認証コードを入力してください。<br>
                    <span class="hint">※有効期限は10分間です。</span>
                </p>
                <p>
                    <label for="two-factor-code">認証コード
                        <input id="two-factor-code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autofocus required placeholder="半角数字6桁" class="two-factor-input" autocomplete="one-time-code">
                    </label>
                </p>
            </fieldset>
            <div class="login-actions">
                <button type="submit">認証してログイン</button>
            </div>
        </form>

        <div class="two-factor-sub-actions">
            <form method="post" action="{{ route('login.two_factor.resend') }}">
                @csrf
                <button type="submit" class="resend-link">認証コードを再送信</button>
            </form>
            <a href="{{ route('login.two_factor.cancel') }}" class="cancel-link">ログイン画面に戻る</a>
        </div>
    </div>
</main>
<footer class="admin-footer">Whiz Kid Project System Manager</footer>
</body>
</html>
