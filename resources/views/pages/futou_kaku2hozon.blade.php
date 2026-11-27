@extends('layouts.frontend')

@section('title', '角２保存袋｜ウィズキッドプロジェクト')
@section('content_class', 'printing')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/futou_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-tables.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/responsive-tables.js') }}"></script>
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ <a href="{{ route('page.show', ['page' => 'futou']) }}">封筒印刷</a> ＞ 角２保存袋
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

<h2>｜角２保存袋</h2>
<div class="futou-head">
	<div class="futou"><img src="{{ asset('img/futou/kaku2hozon.png') }}" alt="角２保存袋のイメージ" class="futou-img"></div>
	<div class="futou-summary">
	<h3>角２保存袋</h3>
	<p>サイズ：定形外250×34×342mm<br>Ａ4が縦に入ります<br>丸タック・紐付</p>
	</div>
</div>

<h4><img src="{{ asset('img/futou/icon_bkcolor.png') }}" width="12" height="auto" alt="" class="icon">黒色印刷　<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</h4>
<table class="responsive">
	 <tr>
	 	<th>枚数</th><th>クラフト120</th><th>ホワイト120</th><th>カラー120</th><th>パステルカラー150</th><th>透けない加工</th>
	 </tr>
	 <tr class="bg">
	 	<td>100</td><td>26,500円</td><td>27,500円</td><td>28,000円</td><td>32,100円</td><td>33,000円</td>
	 </tr>
	 <tr>
	 	<td>200</td><td>35,500円</td><td>36,000円</td><td>37,500円</td><td>44,000円</td><td>45,000円</td>
	 </tr>
	 <tr class="bg">
	 	<td>300</td><td>44,500円</td><td>46,500円</td><td>48,750円</td><td>56,000円</td><td>58,000円</td>
	 </tr>
	 <tr>
	 	<td>400</td><td>54,500円</td><td>55,500円</td><td>58,500円</td><td>69,200円</td><td>71,000円</td>
	 </tr>
	 <tr class="bg">
	 	<td>500</td><td>63,500円</td><td>65,250円</td><td>69,000円</td><td>81,000円</td><td>84,000円</td>
	 </tr>
</table>
<p class="text-r small">※税別</p>

<p class="small bold"><span class="red bold">【注1】</span>カラー120</p>
<p class="small bold">ウグイス・クリーム・オレンジ・イエロー・スカイ・ミズ・グレー・ブルー・グリーン・シルバーの10種類です。<br><img src="{{ asset('img/futou/kaku2hozon_color120_10.png') }}" alt="カラー120色見本"></p>
<hr class="hr-red">

<p class="small bold"><span class="red bold">【注2】</span>パステルカラー150</p>
<p class="small bold">Pグレー・Pブルーの2種類です。<br><img src="{{ asset('img/futou/kaku2hozon_pastel150_2.png') }}" alt="パステルカラー150色見本"></p>
<hr class="hr-red">

<p class="small bold"><span class="red bold">【注3】</span>透けない加工の用紙は、ホワイト150の1種です。<br>
</p>
<hr class="hr-red">

<p class="blue bold">【印刷色について】</p>
<p class="bold"><img src="{{ asset('img/futou/icon_bkcolor.png') }}" width="12" height="auto" alt="" class="icon">黒色印刷</p>
<hr>
<p class="bold"><img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="" class="icon">オーダー印刷色（そっくり印刷色）</p>
<p class="small"> ※＋3,000円が別途掛かります。<br>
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
