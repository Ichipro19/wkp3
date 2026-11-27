@extends('layouts.frontend')

@section('title', '長３窓封筒｜ウィズキッドプロジェクト')
@section('content_class', 'printing')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/futou_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-tables.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/responsive-tables.js') }}"></script>
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ <a href="{{ route('page.show', ['page' => 'futou']) }}">封筒印刷</a> ＞ 長３窓封筒
</div>

<div id="futou"><!-- 封筒印刷 -->

<p><img src="{{ asset('img/futou/futou_top.png') }}" width="600" height="140" alt="封筒印刷" style="vertical-align:bottom"></p>

<nav id="futou">
<ul>
	<li><a href="{{ route('page.show', ['page' => 'futou']) }}#list">｜商品一覧</a></li>
	<li><a href="{{ route('page.show', ['page' => 'futou']) }}#info">｜商品情報</a></li>
	<li><a href="{{ route('page.show', ['page' => 'futou']) }}#howto">｜ご注文方法</a></li>
	<li><a href="{{ route('page.show', ['page' => 'futou']) }}#order">｜ご注文</a></li>
	<li><a href="{{ route('page.show', ['page' => 'futou']) }}#before">｜ご注文の前に</a></li>
	<li><a href="{{ route('page.show', ['page' => 'futou']) }}#aboutpay">｜お支払いについて</a></li>
</ul>
</nav>

<p class="both catch">企業様オリジナルデザインをそのまま作成・版下データがなくてもOK！<br class="none">メール・FAXで簡単にご注文できます！</p>

<h2>｜長３窓封筒</h2>
<div class="futou-head">
	<div class="futou"><img src="{{ asset('img/futou/naga3mado.png') }}" alt="長３窓封筒のイメージ" class="futou-img"></div>
	<div class="futou-summary">
	<h3>長３窓封筒</h3>
	<p>サイズ：定形120×235mm<br>窓：90×45mm<br>Ａ4三折が縦に入ります</p>
	</div>
</div>

<h4><img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="" class="icon">選べる印刷色（11色）　<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</h4>
<table class="responsive">
	 <tr>
	 	<th>枚数</th><th>クラフト70</th><th>カラー70</th><th>パステルカラー80</th><th>ケント80</th><th>透けない加工</th>
	 </tr>
	 <tr class="bg">
	 	<td>500</td><td>9,800円</td><td>10,600円</td><td>12,000円</td><td>10,100円</td><td>11,200円</td>
	 </tr>
	 <tr>
	 	<td>1,000</td><td>12,800円</td><td>14,500円</td><td>15,600円</td><td>13,500円</td><td>15,700円</td>
	 </tr>
	 <tr class="bg">
	 	<td>2,000</td><td>21,000円</td><td>24,300円</td><td>26,500円</td><td>22,200円</td><td>26,700円</td>
	 </tr>
	 <tr>
	 	<td>3,000</td><td>29,000円</td><td>34,100円</td><td>37,500円</td><td>31,000円</td><td>37,700円</td>
	 </tr>
</table>
<p class="text-r small">※税別</p>

<p class="small bold"><span class="red bold">【注1】</span>透けない加工の用紙</p>
<p class="small bold">Pクリーム・Pピンク・Pグリーン・Pブルー・Pグレー・Pアクア・Pホワイトの7種類です。<br><img src="{{ asset('img/futou/naga3mado_sukenai_7.png') }}" alt="透けない加工の用紙色見本"></p>
<hr class="hr-red">
<p class="small bold"><span class="red bold">【注2】</span>パステルカラー80</p>
<p class="small bold">Pクリーム・Pピンク・Pグリーン・Pブルー・Pグレー・Pアクアの6種類です。<br><img src="{{ asset('img/futou/pastel80_6.png') }}" alt="パステルカラー80色見本"></p>
<hr class="hr-red">
<p class="small bold"><span class="red bold">【注3】</span>カラー70</p>
<p class="small bold">ミズ・ウグイス・スカイ・グレー・クリーム・ブルーの6種類です。<br><img src="{{ asset('img/futou/color70_6.png') }}" alt="カラー70色見本"></p>
<hr class="hr-red">
<p class="blue bold">【印刷色について】</p>
<p class="bold"><img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="" class="icon">選べる印刷色（11色）</p>
<p><img src="{{ asset('img/futou/eraberu_sample.png') }}" alt="選べる印刷色見本"></p>
<hr>
<p class="bold"><img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</p>
<p class="small">※＋1,000円が別途掛かります。<br>
※DIC指定もしくは、色サンプルをご郵送下さい。</p>
<br>



<p class="blue bold">【印刷色についての注意点】</p>
<p class="small bold">1.封筒本体の色味・紙質、お客様のPCモニターや出力の環境により仕上がりのイメージに誤差が生じる場合もございます。<br>
2.ＤＩＣでご指定された場合も仕上がりと誤差が生じる場合もございます。<br>
3.封筒本体の紙色、紙質の違いにより再現が困難な場合もございます。<br>
4.金・銀・蛍光色など対応できない色もございます。<br>
上記ご了承上ご注文ください。</p>

<div class="nav-btn">
<a href="{{ route('page.show', ['page' => 'futou']) }}#order"><img src="{{ asset('img/futou/btn_futou_order.png') }}" width="180" height="auto" alt="注文する"></a>
<p class="org bold">まずは、TEL 03-3828-7253へ</p>
<p><img src="{{ asset('img/futou/icon_email_org.png') }}" alt="" class="icon"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ">お問い合わせ</a></p>
<br>
<p class="btn-back"><a href="{{ route('page.show', ['page' => 'futou']) }}#list">＞ 商品一覧に戻る</a></p>
</div>

</div><!-- end#futou -->
@endsection
