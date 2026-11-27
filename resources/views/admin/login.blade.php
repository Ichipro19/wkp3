<!doctype html>
<html lang="ja">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>管理画面ログイン</title><link rel="stylesheet" href="{{ asset('css/admin-holidays.css') }}"></head>
<body class="login-page">
<header class="admin-header"><div class="admin-brand"><img src="{{ asset('img/admin-logo.gif') }}" alt="WKP System Manager"></div></header>
<main class="admin-main login-main">
<div class="login-card">
@if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<form class="login-form" method="post" action="{{ route('login.submit') }}">
    @csrf
    <fieldset>
        <legend>ユーザIDとパスワードを入力して下さい。</legend>
        <p><label>ユーザーID <input name="username" value="{{ old('username') }}" required autocomplete="username"></label></p>
        <p><label>パスワード <input type="password" name="password" required autocomplete="current-password"></label></p>
    </fieldset>
    <div class="login-actions"><button type="submit">ログイン</button></div>
</form>
</div>
</main>
<footer class="admin-footer">Whiz Kid Project System Manager</footer>
</body>
</html>