@extends('layouts.frontend')

@section('title', '角２封筒｜ウィズキッドプロジェクト')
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
　<a href="{{ route('home') }}">ホーム</a> ＞ <a href="{{ route('page.show', ['page' => 'futou']) }}">封筒印刷</a> ＞ 角２封筒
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

<p class="both catch">企業様オリジナルデザインをそのまま作成・版下データがなくてもOK！<br class="none">メール・FAXで簡単にご注文できます！<br class="none">水をはじいて中身を守る「撥水封筒」新発売！</p>

<h2>｜角２封筒</h2>
<div class="futou-head">
	<div class="futou"><img src="{{ asset('img/futou/kaku2.png') }}" alt="角２封筒のイメージ" class="futou-img"></div>
	<div class="futou-summary">
	<h3>角２封筒</h3>
	<p>サイズ：定形外240×332mm<br>Ａ4が縦に入ります</p>
	</div>
</div>

<h4><img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="" class="icon">選べる印刷色（11色）　<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</h4>
<table class="responsive">
	 <tr>
	 	<th>枚数</th><th>クラフト85</th><th>カラー100</th><th>パステルｶﾗー100</th><th>ケント100</th><th>透けない加工</th>
	 </tr>
	 <tr class="bg">
	 	<td>500</td><td>11,745円</td><td>15,308円</td><td>16,208円</td><td>14,858円</td><td>16,620円</td>
	 </tr>
	 <tr>
	 	<td>1,000</td><td>16,610円</td><td>23,735円</td><td>25,535円</td><td>23,510円</td><td>26,360円</td>
	 </tr>
	 <tr class="bg">
	 	<td>2,000</td><td>27,970円</td><td>42,220円</td><td>45,820円</td><td>41,770円</td><td>47,470円</td>
	 </tr>
	 <tr>
	 	<td>3,000</td><td>39,330円</td><td>60,705円</td><td>66,105円</td><td>60,030円</td><td>68,580円</td>
	 </tr>
</table>
<p class="text-r small">※税別</p>

<p class="small bold"><span class="red bold">【注1】</span>透けない加工の用紙</p>
<p class="small bold">Pクリーム・Pピンク・Pグリーン・Pブルー・Pアクア・Pホワイトの６種類です。<br><img src="{{ asset('img/futou/sukenai_6.png') }}" alt="透けない加工の用紙色見本"></p>
<hr class="hr-red">
<p class="blue bold">【印刷色について】</p>
<p class="bold"><img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="" class="icon">選べる印刷色（11色）</p>
<p><img src="{{ asset('img/futou/eraberu_sample.png') }}" alt="選べる印刷色見本"></p>
<hr>
<p class="bold"><img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</p>
<p class="small">※＋1,000円が別途掛かります。<br>
※DIC指定もしくは、色サンプルをご郵送下さい。</p>
<br>

<h4><img src="{{ asset('img/futou/icon_fullcolor.png') }}" width="12" height="auto" alt="" class="icon">フルカラー印刷</h4>
<table>
	 <tr>
	 	<th>枚数</th><th>クラフト85</th><th>パステルカラー100</th><th>ケント100</th>
	 </tr>
	 <tr class="bg">
	 	<td>100</td><td>5,866円</td><td>6,496円</td><td>6,285円</td>
	 </tr>
	 <tr>
	 	<td>200</td><td>7,334円</td><td>8,800円</td><td>8,172円</td>
	 </tr>
	 <tr class="bg">
	 	<td>300</td><td>8,800円</td><td>10,896円</td><td>10,057円</td>
	 </tr>
	 <tr>
	 	<td>400</td><td>10,266円</td><td>13,200円</td><td>11,943円</td>
	 </tr>
	 <tr class="bg">
	 	<td>500</td><td>12,000円</td><td>17,000円</td><td>15,500円</td>
	 </tr>
	 <tr>
	 	<td>1,000</td><td>18,647円</td><td>26,500円</td><td>25,000円</td>
	 </tr>
	 <tr class="bg">
	 	<td>2,000</td><td>32,896円</td><td>47,143円</td><td>43,000円</td>
	 </tr>
	 <tr>
	 	<td>3,000</td><td>48,400円</td><td>70,000円</td><td>65,000円</td>
	 </tr>
</table>
<p class="text-r small">※税別</p>

<p class="small bold"><span class="red bold">【注1】</span>パステルカラー100</p>
<p class="small bold">Pブルー・Pピンク・Pグリーン・Pグレー・Pアクア・Pホワイトの6種類です。<br><img src="{{ asset('img/futou/pastel100_6.png') }}" alt="パステルカラー100色見本"></p>
<hr class="hr-red">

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
