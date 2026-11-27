@extends('layouts.frontend')

@section('title', 'メンテナンス中')

@section('content')
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>メンテナンス中</title>
<style>
body{
    font-family: sans-serif;
    background:#f5f7fa;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.container{
    background:#fff;
    padding:40px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.1);
    max-width:600px;
    text-align:center;
}
h1{
    color:#333;
}
p{
    color:#666;
    line-height:1.8;
}
</style>
</head>
<body>
<div class="container">
<h1>メンテナンス中のお知らせ</h1>

<p>
現在、システムのセキュリティ対策のため
緊急メンテナンスを実施しております。
</p>

<p>
ご不便をおかけいたしますが、
作業完了までしばらくお待ちください。
</p>

<p>
公開再開予定は改めてお知らせいたします。
</p>

</div>
</body>
</html>
@endsection
