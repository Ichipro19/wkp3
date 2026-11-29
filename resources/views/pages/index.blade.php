@extends('layouts.frontend')

@section('title', '名刺印刷・封筒印刷・宅配袋・A4プリンタ帳票カット紙ならウィズキッド')
@section('header_aside', '名刺印刷・封筒印刷／宅配袋・A4プリンタ帳票カット紙・チェーンストア統一伝票／HP更新')
@section('content_class', 'top')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<p><a href="{{ route('page.show', ['page' => 'lp']) }}"><img src="{{ asset('img/banner_meishi.gif') }}" width="600px" height="160px" alt="名刺無料サンプルキャンペーン" style="border:1px solid #CCC"></a></p>

<h2>｜印刷｜</h2>
<p id="data-free"><img src="{{ asset('img/top_print.png') }}" width="600" height="68" alt="版下データ作成無料・完全オーダーOK！"></p>
<h3 class="print">｜名刺印刷</h3>
<img class="products" src="{{ asset('img/top_namecard.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark blue">&#9654;</span> 企業様オリジナル名刺をそのまま作成</li>
	<li><span class="listmark blue">&#9654;</span> 特急印刷にも対応</li>
	<li><span class="listmark blue">&#9654;</span> 名刺印刷サンプル無料作成キャンペーン中</li>
</ul>
<p class="top-link both"><a href="{{ route('page.show', ['page' => 'meishi']) }}">詳細はこちら</a></p>
<h3 class="print">｜封筒印刷</h3>
<img class="products" src="{{ asset('img/top_envelope.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark blue">&#9654;</span> 企業様オリジナル封筒をそのまま作成</li>
	<li><span class="listmark blue">&#9654;</span> 小ロットにも対応</li>
	<li><span class="listmark blue">&#9654;</span> 各種サイズ豊富な封筒を取り扱っています。</li>
</ul>
<p class="top-link both"><a href="{{ route('page.show', ['page' => 'futou']) }}">詳細はこちら</a></p>

<h2>｜消耗品｜</h2>
<p><img src="{{ asset('img/top_oa.png') }}" width="600" height="68" alt="安さと品質の良さで選ばれています！"></p>
<p class="bulk-order">［ <a href="{{ route('order') }}">消耗品一覧</a> ］</p>
<h3 class="oa-supply">｜チェーンストア統一伝票</h3>
<img class="products" src="{{ asset('img/top_chainstoreslip.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark pink">&#9654;</span> 安心の国産品</li>
	<li><span class="listmark pink">&#9654;</span> すべてマイクロミシン加工の高品質</li>
	<li><span class="listmark pink">&#9654;</span> １箱から全国送料無料（沖縄・離島除く）</li>
</ul>
	<br>
	<h4 style="margin-top:10px;width:100%;background-color: dodgerblue;color:white;padding:3px 0px;text-align: center">
		価格改定のお知らせ（2026年7月1日受付分より）</h4>
	<div style="padding:5px;border:2px solid dodgerblue;margin:0px auto">
		<p>
			手書用＜NOあり＞　　　　 ￥6,490　→　<span class="bold red">￥7,150</span>（税別）<br>
			タイプ用＜NOなし＞　　　 ￥5,280　→　<span class="bold red">￥5,810</span>（税別）<br>
			タイプ用１型＜NOなし＞　 ￥5,435　→　<span class="bold red">￥5,980</span>（税別）<br>
			ターンアラウンド用１型　　￥5,280　→　<span class="bold red">￥5,810</span>（税別）<br>
			ターンアラウンド用２型　　￥5,280　→　<span class="bold red">￥5,810</span>（税別）<br>
		</p>
	</div>
	<br>

<p class="top-link both"><a href="{{ route('page.show', ['page' => 'chainstoretoitsu']) }}">詳細はこちら</a></p>
<h3 class="oa-supply">｜A4プリンタ帳票 カット紙（マルチタイプ帳票）</h3>
<img class="products" src="{{ asset('img/top_oaslip.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark pink">&#9654;</span> 便利なミシン目入り</li>
	<li><span class="listmark pink">&#9654;</span> 穴付きタイプはそのままファイリング可能</li>
</ul>
	<br>
	<h4 style="margin-top:10px;width:100%;background-color: dodgerblue;color:white;padding:3px 0px;text-align: center">
		価格改定のお知らせ（2026年5月1日受付分より）</h4>
	<div style="padding:5px;border:2px solid dodgerblue;margin:0px auto">

		<p>
			穴なしタイプ　2分割＜白地＞　　　　￥3,520　→　<span class="bold red">￥3,900</span>（税別）<br>
			穴なしタイプ　3分割＜白地＞　　　　￥3,520　→　<span class="bold red">￥3,900</span>（税別）<br>
			<br>
			穴付きタイプ　4穴2分割＜白地＞　　￥3,740　→　<span class="bold red">￥4,100</span>（税別）<br>
			穴付きタイプ　4穴2分割＜カラー＞　￥4,620　→　<span class="bold red">￥5,100</span>（税別）<br>
			穴付きタイプ　6穴3分割＜白地＞　　￥3,740　→　<span class="bold red">￥4,100</span>（税別）<br>
			穴付きタイプ　6穴3分割＜カラー＞　￥4,620　→　<span class="bold red">￥5,100</span>（税別）<br>
		</p>
	</div>
	<br>
<p class="top-link both"><a href="{{ route('page.show', ['page' => 'multi']) }}">詳細はこちら</a></p>
<h3 class="oa-supply">｜宅配袋</h3>
<img class="products" src="{{ asset('img/top_courierbag.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark pink">&#9654;</span> 宅配便に便利なマチのある宅配封筒</li>
	<li><span class="listmark pink">&#9654;</span> 利用目的に応じてサイズ・紙質を選べます。</li>
	<li><span class="listmark pink">&#9654;</span> 厚手で丈夫な国産品</li>
</ul>
	<br>
	<h4 style="width:100%;background-color: dodgerblue;color:white;padding:3px 0px;text-align: center">
		価格改定のお知らせ（2026年4月15日受付分より）</h4>
	<div style="padding:5px;border:2px solid dodgerblue;margin:0px auto">

		<p>白無地　Lサイズ　￥3,600　→　<span class="bold red">￥3,950</span>（税別）<br>
			白無地　Sサイズ　￥2,880　→　<span class="bold red">￥3,150</span>（税別）<br>
			<br>
			PET貼　Lサイズ　￥4,400　→　<span class="bold red">￥4,850</span>（税別）<br>
			PET貼　Sサイズ　￥3,550　→　<span class="bold red">￥3,900</span>（税別）<br>
		</p>
	</div>
	<br>
<p class="top-link both"><a href="{{ route('page.show', ['page' => 'takuhai']) }}">詳細はこちら</a></p>

<h3 class="oa-supply">｜消耗品一覧</h3>
<img class="products" src="{{ asset('img/top_oasupply.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark pink">&#9654;</span> 全商品の一覧ページです。</li>
	<li><span class="listmark pink">&#9654;</span> 複数の商品のご購入はこちらが便利です。</li>
</ul>
<p class="top-link both"><a href="{{ route('order') }}">詳細はこちら</a></p>

<h2>｜ホームページ｜</h2>
<p><img src="{{ asset('img/top_hp.png') }}" width="600" height="68" alt="面倒な更新作業もお任せ下さい！"></p>
<h3 class="hp">｜ホームページ更新</h3>
<img class="products" src="{{ asset('img/top_hpupdate.png') }}" width="100" height="100" alt="">
<ul>
	<li><span class="listmark green">&#9654;</span> 画像の差替えやテキストの変更</li>
	<li><span class="listmark green">&#9654;</span> ニュースやトピックスなどの定期的な更新作業</li>
	<li><span class="listmark green">&#9654;</span> ホームページのリニューアルもいたします。</li>
</ul>
<p class="top-link both"><a href="{{ route('page.show', ['page' => 'hp']) }}">詳細はこちら</a></p>

<hr>
@endsection
