@extends('layouts.frontend')

@section('title', '角８封筒（給与・月謝）｜ウィズキッドプロジェクト')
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
　<a href="{{ route('home') }}">ホーム</a> ＞ <a href="{{ route('page.show', ['page' => 'futou']) }}">封筒印刷</a> ＞ 角８封筒（給与・月謝）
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

<h2>｜角８封筒（給与・月謝）</h2>
<div class="futou-head">
	<div class="futou"><img src="{{ asset('img/futou/kaku8.png') }}" alt="角８封筒（給与・月謝）のイメージ" class="futou-img"></div>
	<div class="futou-summary">
	<h3>角８封筒（給与・月謝）</h3>
	<p>サイズ：定形119×197mm<br>B5三折が縦に入ります</p>
	</div>
</div>

<h4><img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="" class="icon">選べる印刷色（11色）　<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</h4>
<table>
	 <tr>
	 	<th>枚数</th><th>クラフト85</th><th>カラー85</th>
	 </tr>
	 <tr class="bg">
	 	<td>100</td><td>6,700円</td><td>6,820円</td>
	 </tr>
	 <tr>
	 	<td>200</td><td>7,110円</td><td>7,350円</td>
	 </tr>
	 <tr class="bg">
	 	<td>300</td><td>7,520円</td><td>7,890円</td>
	 </tr>
	 <tr>
	 	<td>400</td><td>7,930円</td><td>8,410円</td>
	 </tr>
	 <tr class="bg">
	 	<td>500</td><td>8,350円</td><td>8,950円</td>
	 </tr>
	 <tr>
	 	<td>1,000</td><td>10,410円</td><td>11,610円</td>
	 </tr>
</table>
<p class="text-r small">※税別</p>

<p class="small bold"><span class="red bold">【注1】</span>カラー85</p>
<p class="small bold">ウグイス・クリーム・オレンジ・イエロー・スカイ・ミズ・グレー・ブルー・グリーンの9種類です。<br><img src="{{ asset('img/futou/kaku8_color85_9.png') }}" alt="カラー85色見本"></p>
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
