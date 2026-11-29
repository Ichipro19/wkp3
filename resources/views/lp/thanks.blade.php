<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>名刺サンプル無料作成キャンペーン実施中！</title>
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lp-form.css') }}">
</head>
<body>
<div id="container">
    <header id="header">
        <h1>ウィズキッドプロジェクトの期間限定！名刺サンプル無料作成キャンペーン</h1>
        <img src="{{ asset('img/lp/meishi_campaign_title.gif') }}" width="960" height="235" alt="名刺サンプル無料キャンペーン">
    </header>
    <div id="lp">
        <p><span class="ftj">送信完了しました。</span></p>
        <p>名刺サンプルのご請求をいただきまして、誠にありがとうございます。<br>
            自動送信メールが送信されますので、ご確認をお願い申し上げます。<br>
            また、弊社担当より折り返しご連絡をさせていただきますので今しばらくお待ちくださいませ。</p>
        <p><span class="ftjn">ご請求番号：<span class="crimson">{{ $id }}</span></span></p>
        @if (session('sample_campaign_mail_failed'))<p class="error" role="alert">お申し込みの登録は完了しましたが、メール通知に失敗しました。重複登録を避けるため再申込せず、受付番号を添えてお問い合わせください。</p>@endif
        <p><span class="smj">＊自動送信メールが届かない場合は、ご請求番号をお控えの上、03-3828-7253 までお問い合わせください。</span></p>
        <p><a href="{{ route('home') }}" class="backButton">ホーム</a></p>
    </div>
    <footer>
        <ul>
            <li><a href="{{ route('home') }}">ホーム</a>｜</li>
            <li><a href="{{ route('page.show', ['page' => 'company']) }}">会社案内</a>｜</li>
            <li><a href="{{ route('page.show', ['page' => 'payment']) }}">お支払い方法</a>｜</li>
            <li><a href="{{ route('page.show', ['page' => 'law']) }}">法令に基づく表記</a>｜</li>
            <li><a href="{{ route('page.show', ['page' => 'contact']) }}">お問い合わせ</a></li>
        </ul>
        <small>Copyright © {{ date('Y') }} Whiz Kid Project All rights reserved.</small>
    </footer>
    <div id="page-top"><a href="#header">&#9650;</a></div>
</div>
</body>
</html>
