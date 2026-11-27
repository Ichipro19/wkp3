@extends('layouts.frontend')

@section('title', '休業日のご案内')

@section('content')
<div id="bread"><a href="{{ route('home') }}">ホーム</a> ＞ 休業日のご案内</div>
<div id="info-closed">
    <h2 class="both">｜休業日のご案内</h2>
    <p>現在、公開中の休業日案内はありません。</p>
    <p>ご不明な点は<a href="{{ route('page.show', ['page' => 'contact']) }}">お問い合わせ</a>ください。</p>
</div>
@endsection