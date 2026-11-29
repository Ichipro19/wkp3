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
        <p>ご入力内容をご確認ください。</p>
        @if ($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
        @foreach ($details as $group => $fields)
            <table class="kakunin lp-confirm-group">
                @foreach ($fields as $name => $value)
                    <tr>
                        @if ($loop->first)<th rowspan="{{ count($fields) }}">{{ $group }}</th>@endif
                        <td class="subtd">{{ $name }}</td>
                        <td style="white-space: pre-wrap; overflow-wrap: anywhere">{{ $value }}@if ($group === '添付ファイル')
                            @foreach ($campaign['files'] as $key => $file)
                                @if (config("sample_campaign.file_labels.$key") === $name && in_array(strtolower(pathinfo($file['path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'], true))
                                    <img class="lp-upload-preview" src="{{ route('lp.preview', ['token' => $campaign['token'], 'key' => $key]) }}" alt="{{ $name }}のプレビュー">
                                @endif
                            @endforeach
                        @endif</td>
                    </tr>
                @endforeach
            </table>
        @endforeach
        <div style="text-align:center">
            <form method="post" action="{{ route('lp.complete') }}">@csrf <input type="hidden" name="token" value="{{ $campaign['token'] }}"><button class="sendButton" type="submit">入力内容を送信</button></form>
            <form method="post" action="{{ route('lp.back') }}">@csrf <p><button class="backButton" type="submit">入力画面へ戻る</button></p></form>
        </div>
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
