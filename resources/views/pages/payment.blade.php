@extends('layouts.frontend')

@section('title', 'お支払い方法｜ウィズキッドプロジェクト')
@section('content_class', 'Information')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/info.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ お支払い方法
</div>

<div id="info"><!-- お支払い方法 -->

<h2 class="both">｜お支払い方法</h2>

<p class="text">ウィズキッドプロジェクトをご利用いただきましてありがとうございます。<br class="none">お支払い方法は「銀行振込」「郵便振替」の２種類です。<br class="none">商品到着後（更新作業の場合は本番アップ完了後）7日以内にご入金をお願い致します。</p>
<p class="text small">※3万円を超えるお買い上げは、先払いとなります。</p>

<h3 class="subtitle">銀行振込</h3>
<hr class="subtitle">

<div class="account">
	<h4>りそな銀行</h4>
	<p>名　義：有限会社ウィズキッドプロジェクト<br>
	支店名：日暮里支店／当座<br>
	口座番号：0531925</p>
	<hr>
	
	<h4>みずほ銀行</h4>
	<p>名　義：有限会社ウィズキッドプロジェクト<br>
	支店名：根津支店／普通<br>
	口座番号：1693808</p>
	<hr>
	
	<h4>PayPay銀行</h4>
	<p>名　義：イソ　ナミオ<br>
	支店名：本店営業部／普通<br>
	口座番号：3537806</p>
	<hr>
	
	<h4>楽天銀行</h4>
	<p>名　義：イソ　ナミオ<br>
	支店名：支店番号207／普通<br>
	口座番号：2092859</p>
	<br>
</div>
	
	<p class="text small">振込手数料はお客様のご負担となります。ご了承下さい。</p>

<h3 class="subtitle">郵便振替</h3>
<hr class="subtitle">

<div class="account">
	<h4>ゆうちょ銀行</h4>
	<p>名　義：有限会社ウィズキッドプロジェクト<br>
	口座番号：00100-5-706629</p>
</div>

<p class="text small">振込手数料はお客様のご負担となります。ご了承下さい。</p>

<h3 class="subtitle" id="shipping">配送について</h3>
<hr class="subtitle">

<p class="text"><span class="listmark">&#9654;</span> <span class="bold">名刺印刷</span><br>全国送料無料です。（クロネコＤＭ便）<br>
宅配便（別費用）ご希望の場合は、事前にお問合せ下さい。</p>
	
<p class="text"><span class="listmark">&#9654;</span> <span class="bold">封筒印刷・消耗品</span><br>
全国送料無料です。（沖縄・離島除く）</p>



</div><!-- end#info -->
@endsection
