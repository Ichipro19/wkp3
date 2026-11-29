@extends('layouts.frontend')

@section('title', '安いチェーンストア統一伝票｜ウィズキッドプロジェクト')
@section('content_class', 'supplies')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/toitsu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/post.js') }}"></script>
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ チェーンストア統一伝票
</div>

<div id="toitsu"><!-- チェーンストア統一伝票 -->

<p><img src="{{ asset('img/toitsu/toitsu_top.png') }}" width="600" height="140" alt="チェーンストア統一伝票" style="vertical-align:bottom"></p>

<nav id="toitsu">
<ul>
	<li><a href="#info">｜商品情報</a></li>
	<li><a href="#howto">｜ご注文方法</a></li>
	<li><a href="#order">｜ご注文</a></li>
	<li><a href="#before">｜ご注文の前に</a></li>
	<li><a href="#aboutpay">｜お支払いについて</a></li>
</ul>
</nav>

<p class="both catch">高品質の国産チェーンストア統一伝票！名入れ印刷も承ります！<br class="none">１箱から全国送料無料！<span class="small">（離島・沖縄除く）</span></p>

<h2 id="info" class="both">｜商品情報</h2>

<p class="yellow-head">
<div style="background-color:#FFD464;padding:10px;border-bottom:2px solid gray;border-radius:5px;margin-bottom:10px">チェーンストア統一伝票は1箱(1,000set) 5,810円〜　※税別</div></p>

<div class="p-info p-left">
	<h3>手書用＜NOあり＞</h3>
	<a href="{{ asset('img/toitsu/tegaki.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/tegaki_noari_thum.png') }}" alt="手書用 NOあり" class="p-img"></a>
	<ul>
		<li class="pink">仕　様</li>
		<li><span class="listmark pink">&#9654;</span> 10.5”×5”（267×127㎜）</li>
		<li><span class="listmark pink">&#9654;</span> 5枚複写</li>
	</ul>
		<p class="price">1箱(1,000set) <span class="red bold">7,150円</span></p>
	<p><a href="#tegaki" class="order">ご注文はこちら</a></p>
</div>

<div class="p-info p-right">
	<h3>タイプ用＜NOなし＞</h3>
	<a href="{{ asset('img/toitsu/type_nonashi.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/type_nonashi_thum.png') }}" alt="タイプ用 NOなし" class="p-img"></a>
	<ul>
		<li class="pink">仕　様</li>
		<li><span class="listmark pink">&#9654;</span> 10”×5”（254×127㎜）</li>
		<li><span class="listmark pink">&#9654;</span> 5枚複写</li>
	</ul>
	<p class="price">1箱(1,000set) <span class="red bold">5,810円</span></p>
	<p><a href="#type" class="order">ご注文はこちら</a></p>
</div>

<div class="p-info p-left">
	<h3>タイプ用１型＜NOなし＞</h3>
	<a href="{{ asset('img/toitsu/type1_nonashi.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/type1_nonashi_thum.png') }}" alt="タイプ用 1型 NOなし" class="p-img"></a>
	<ul>
		<li class="pink">仕　様</li>
		<li><span class="listmark pink">&#9654;</span> 11”×5”（279×127㎜）</li>
		<li><span class="listmark pink">&#9654;</span> 5枚複写</li>
	</ul>
	<p class="price">1箱(1,000set) <span class="red bold">5,980円</span></p>
	<p><a href="#type1" class="order">ご注文はこちら</a></p>
</div>

<div class="p-info p-right">
	<h3>ターンアラウンド用１型</h3>
	<a href="{{ asset('img/toitsu/turnaround1.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/turnaround1_thum.png') }}" alt="ターンアラウンド用１型" class="p-img"></a>
	<ul>
		<li class="pink">仕　様</li>
		<li><span class="listmark pink">&#9654;</span> 12”×5”（305×127㎜）</li>
		<li><span class="listmark pink">&#9654;</span> 5枚複写</li>
	</ul>
	<p class="price">1箱(1,000set) <span class="red bold">5,810円</span></p>
	<p><a href="#ta1" class="order">ご注文はこちら</a></p>
</div>

<div class="p-info p-left">
	<h3>ターンアラウンド用２型</h3>
	<a href="{{ asset('img/toitsu/turnaround2.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/turnaround2_thum.png') }}" alt="ターンアラウンド用2型" class="p-img"></a>
	<ul>
		<li class="pink">仕　様</li>
		<li><span class="listmark pink">&#9654;</span> 12”×5”（305×127㎜）</li>
		<li><span class="listmark pink">&#9654;</span> 5枚複写</li>
	</ul>
	<p class="price">1箱(1,000set) <span class="red bold">5,810円</span></p>
	<p><a href="#ta2" class="order">ご注文はこちら</a></p>
</div>
<p class="yellow-head both"><img src="{{ asset('img/toitsu/subtitle_2.png') }}" width="380" height="30" alt="上記商品以外の取扱もございます。名入れも承ります。" style="vertical-align:bottom"></p>
<p class="both contact">取扱商品・名入れ印刷のお問い合わせはお気軽にどうぞ。</p>
<p class="contact-btn"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org">TEL 03-3828-7253</span></p>
<br>

<h2 id="howto" class="both">｜ご注文方法</h2>

<h3 class="subtitle">チェーンストア統一伝票ご注文の流れ</h3>
<hr class="subtitle">

	<div class="flow-head">
	<h4>買い物カゴ</h4><span class="pink f-allow">&#9660;</span>
	</div>

	<div class="detail">
		<p style="border-top:none"><span class="bold"><span class="org bold">買い物カゴ</span>がご利用いただけます。</span><br>
		数量を入力し<span class="org bold">カゴに入れる</span>ボタンをクリックして下さい。<br>買い物カゴの内容がご確認いただけます。</p>
		<p style="text-align:right"><a href="#fax"><img src="{{ asset('img/meishi/icon_fax.png') }}" width="18" height="auto" alt="" class="icon">FAXでのご注文はこちら</a></p>
	</div>

	<div class="flow-head both">
	<h4>ご注文<br>フォーム</h4><span class="pink f-allow">&#9660;</span>
	</div>

	<div class="detail">
		<p><span class="bold">【お客様情報の入力】</span><br>
		お客様の基本情報のご入力とお支払い方法もお選び下さい。<br>
		<span class="pink small">※SSL 機能を使用しています。</span></p>
	</div>

	<div class="flow-head both">
	<h4>ご注文の<br>確認</h4><span class="pink f-allow">&#9660;</span>
	</div>

	<div class="detail">
		<p><span class="pink bold">ご注文の商品とお客様情報の確認をお願いします。</span><br>
		内容がよろしければ<span class="pink bold">確定ボタン</span>をクリックして下さい。</p>
	</div>

	<div class="flow-head both">
	<h4>ご注文<br>完了</h4><span class="pink f-allow">&#9660;</span>
	</div>

	<div class="detail">
		<p><span class="pink bold">弊社より確認メールを送らせていただきます。</span><br>
		納品予定日・請求書をメールにてご送付させていただきます。</p>
	</div>

	<div class="flow-head both">
	<h4>商品の発送</h4><span class="pink f-allow">&#9660;</span>
	</div>

	<div class="detail">
		<p><span class="pink bold">ご注文はPM2:00締切で翌日お届け予定となります。<br>
		東北・北関東・中国・四国・九州は、翌々日お届け予定となります。<br>
		北海道は、翌翌々（3日目）のお届け予定となります。</span><br>
		<span class="small">※郡部は、中継によりお届けが遅れる場合がございます。</span></p>
	</div>

	<div class="flow-head both">
	<h4>お支払い</h4>
	</div>

	<div class="detail">
		<p><span class="pink bold">商品到着後７日以内に郵便振替または銀行振込にてご入金をお願い致します。</span><br>
		<span class="small">※商品は、メーカー直送となります。請求書はメールにてご送付いたします。<br>※請求書の郵送ご希望の場合は、ご注文時にお申し付け下さい。</span></p>
	</div>

<h2 id="order" class="both">｜チェーンストア統一伝票のご注文</h2>

<div class="attention">
<p><img src="{{ asset('img/icon_box.png') }}" alt="">ご注文は<span class="org bold">１箱</span>から<span class="org bold">全国送料無料</span>です！<span class="small">（沖縄・離島除く）</span></p>
</div>
<br>
<div class="go-cart"><a href="{{ route('cart.index') }}"><img src="{{ asset('img/icon_cart.png') }}" alt="カート">カゴをみる</a>　<a href="{{ route('order') }}"><img src="{{ asset('img/icon_bulk_order.png') }}" alt="消耗品一覧">まとめて購入</a></div>
<hr>

	<div class="products" id="tegaki"><!-- 手書用＜NOあり＞ -->

		<div class="p-img">
		<a href="{{ asset('img/toitsu/tegaki.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/tegaki_noari_thum.png') }}" alt="手書用 NOあり"></a>
		</div>
		<div class="details">
			<p>チェーンストア統一伝票</p>
			<p class="p-name">手書用＜NOあり＞</p>
			<p class="sub-info">数量：1箱（1,000set）<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">7,150円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="5" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products" id="type"><!-- タイプ用＜NOなし＞ -->

		<div class="p-img">
		<a href="{{ asset('img/toitsu/type_nonashi.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/type_nonashi_thum.png') }}" alt="タイプ用 NOなし"></a>
		</div>
		<div class="details">
			<p>チェーンストア統一伝票</p>
			<p class="p-name">タイプ用＜NOなし＞</p>
			<p class="sub-info">数量：1箱（1,000set）<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">5,810円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="6" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products" id="type1"><!-- タイプ用１型＜NOなし＞ -->

		<div class="p-img"><a href="{{ asset('img/toitsu/type1_nonashi.gif') }}" class="popup-img"><a href="{{ asset('img/toitsu/type1_nonashi.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/type1_nonashi_thum.png') }}" alt="タイプ用 1型 NOなし"></a></div>
		<div class="details">
			<p>チェーンストア統一伝票</p>
			<p class="p-name">タイプ用１型＜NOなし＞</p>
			<p class="sub-info">数量：1箱（1,000set）<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">5,980円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="7" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products" id="ta1"><!-- ターンアラウンド用１型 -->

		<div class="p-img">
		<a href="{{ asset('img/toitsu/turnaround1.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/turnaround1_thum.png') }}" alt="ターンアラウンド用１型"></a>
		</div>
		<div class="details">
			<p>チェーンストア統一伝票</p>
			<p class="p-name">ターンアラウンド用１型</p>
			<p class="sub-info">数量：1箱（1,000set）<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">5,810円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="8" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products" id="ta2"><!-- ターンアラウンド用２型 -->

		<div class="p-img">
		<a href="{{ asset('img/toitsu/turnaround2.png') }}" class="popup-img"><img src="{{ asset('img/toitsu/turnaround2_thum.png') }}" alt="ターンアラウンド用2型"></a>
		</div>
		<div class="details">
			<p>チェーンストア統一伝票</p>
			<p class="p-name">ターンアラウンド用２型</p>
			<p class="sub-info">数量：1箱（1,000set）<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">5,810円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="9" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="go-cart"><a href="{{ route('cart.index') }}"><img src="{{ asset('img/icon_cart.png') }}" alt="カート">カゴをみる</a>　<a href="{{ route('order') }}"><img src="{{ asset('img/icon_bulk_order.png') }}" alt="消耗品一覧">まとめて購入</a></div>

<h3 class="subtitle both" id="fax">FAXでのご注文はこちら</h3>
<hr class="subtitle">

<div class="order-fax">
<p class="pdf">&#9312; <a href="{{ asset('pdf/oa_order.pdf') }}"><img src="{{ asset('img/takuhai/pdf_dl.png') }}" alt="FAX注文書ダウンロード" style="vertical-align:bottom"></a></p>
<p class="faxnm">&#9313; <img src="{{ asset('img/meishi/orderfax.png') }}" alt="FAXでのご注文"><br><span class="bold" style="padding-left:0.5em">03-3828-7254</span></p>
</div>


<h3 class="subtitle both" id="before">ご注文前にご確認ください</h3>
<hr class="subtitle">

	<div class="order-before">
		<p class="note">※配送について<br>
		宅配業者の中継により配送予定日に到着しない場合もございます。<br>
		時間指定は、承っておりません。予めご了承下さい。</p>
	<br>
	<p class="note">※お支払いについて<br>
	商品は、メーカー直送となります。請求書はメールにてご送付いたします。<br>
	請求書の郵送ご希望の場合は、ご注文時にお申し付け下さい。<br>
	商品到着後7日以内に郵便振替又は、銀行振込にてご入金をお願い致します。<br>
	3万円を超えるお買い上げの場合は、ご入金確認後の発送となります。
	</p>
	<br><p class="note">上記ご了承上ご注文下さい。</p>
	<br>
		<div class="contact-before">
		<p class="mailtel"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org bold">TEL 03-3828-7253</span></p>
		<p>ご不明な点はお気軽にお問い合わせください。<br class="none">営業担当が対応させていただきます。</p>
		</div>
	</div>

</div><!-- end#takuhai -->
@endsection
