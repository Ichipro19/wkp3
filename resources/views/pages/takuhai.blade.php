@extends('layouts.frontend')

@section('title', '激安宅配袋｜安い宅配袋ならウィズキッドプロジェクト')
@section('content_class', 'supplies')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/takuhai.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/post.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ 宅配袋
</div>

<div id="takuhai"><!-- 宅配袋 -->

<p><img src="{{ asset('img/takuhai/takuhai_top.png') }}" width="600" height="140" alt="宅配袋" style="vertical-align:bottom"></p>

<nav id="takuhai">
<ul>
	<li><a href="#info">｜商品情報</a></li>
	<li><a href="#howto">｜ご注文方法</a></li>
	<li><a href="#order">｜ご注文</a></li>
	<li><a href="#before">｜ご注文の前に</a></li>
	<li><a href="#aboutpay">｜お支払いについて</a></li>
</ul>
</nav>

<p class="both catch">耐水性のＰＥＴ貼と厚手で丈夫な白無地の宅配袋はＬ・Ｓの2サイズ、<br class="none">封をするのに便利なテープ付き！</p>

<h2 id="info" class="both">｜商品情報</h2>

<h3 class="subtitle">白無地宅配袋</h3>
<hr class="subtitle">

<p class="yellow-head"><img src="{{ asset('img/takuhai/subtitle_1.png') }}" width="380" height="30" alt="書類などの発送に便利な宅配袋100枚2,400円〜" style="vertical-align:bottom">　※税別</p>

<div class="p-info">
<img src="{{ asset('img/takuhai/takuhai_shiromuji.png') }}" alt="白無地宅配袋">
		<ul>
			<li class="pink">仕　様</li>
			<li><span class="listmark pink">&#9654;</span> 晒片ツヤ120ｇ/㎡（厚手）</li>
			<li class="small"><span class="listmark pink">&#9654;</span> Lサイズ：320(巾)×430(丈)×100(マチ)+50(封)<br>
			<span class="listmark pink">&#9654;</span> Sサイズ：260(巾)×330(丈)×80(マチ)+50(封)</li>
			<li><span class="listmark pink">&#9654;</span> 封かんテープ付き</li>
		</ul>
		<div class="both order">
			１包(100枚) <span class="red bold">3,150円〜</span><a href="#muji">ご注文はこちら</a></div>
</div>

<h3 class="subtitle">PETフィルム貼宅配袋</h3>
<hr class="subtitle">

<p class="yellow-head"><img src="{{ asset('img/takuhai/subtitle_2.png') }}" width="380" height="30" alt="水に強いPETフィルム貼宅配袋100枚2,940円〜" style="vertical-align:bottom">　※税別</p>

<div class="p-info">
<img src="{{ asset('img/takuhai/takuhai_pet.png') }}" alt="PETフィルム貼宅配袋">
		<ul>
			<li class="pink">仕　様</li>
			<li><span class="listmark pink">&#9654;</span> 晒100ｇ/㎡＋PETフィルム貼（耐水性）</li>
			<li class="small"><span class="listmark pink">&#9654;</span> Lサイズ：320(巾)×430(丈)×100(マチ)+50(封)<br>
			<span class="listmark pink">&#9654;</span> Sサイズ：260(巾)×330(丈)×80(マチ)+50(封)</li>
			<li><span class="listmark pink">&#9654;</span> 封かんテープ付き</li>
		</ul>
		<div class="both order">
			１包(100枚) <span class="red bold">3,900円〜</span><br><a href="#pet">ご注文はこちら</a></div>
</div>

<p class="yellow-head"><img src="{{ asset('img/takuhai/subtitle_3.png') }}" width="380" height="30" alt="宅配袋のサンプルもご用意しています！" style="vertical-align:bottom"></p>
<br>
<p class="both contact">サンプルのお申し込み・お問い合わせはお気軽にどうぞ。</p>
<p class="contact-btn"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org">TEL 03-3828-7253</span></p>
<br>

<h2 id="howto" class="both">｜ご注文方法</h2>

<h3 class="subtitle">宅配袋ご注文の流れ</h3>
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
		<p><span class="pink bold">ご注文はAM11：00締切で翌日出荷、翌々日のお届け予定となります。<br>
		東京･神奈川･埼玉･千葉は翌日、直送便（一部地域除く）。<br>
		北海道・中国・四国・九州は、翌翌々(3日目)のお届け予定となります。</span><br>
		<span class="small">※直送便は、お留守の場合持ち返り後、再配送となります。<br>予め御了承ください。<br>（宅配便お届けに変更ができます。ご注文の際ご指示ください。）</span></p>
	</div>

	<div class="flow-head both">
	<h4>お支払い</h4>
	</div>

	<div class="detail">
		<p><span class="pink bold">商品到着後７日以内に郵便振替または銀行振込にてご入金をお願い致します。</span><br>
		<span class="small">※商品は、メーカー直送となります。請求書はメールにてご送付いたします。<br>※請求書の郵送ご希望の場合は、ご注文時にお申し付け下さい。</span></p>
	</div>

<h2 id="order" class="both">｜宅配袋のご注文</h2>

<div class="attention">
<img src="{{ asset('img/takuhai/icon_caution.png') }}" alt="">
<p>ご注文は<span class="org">２包み</span>からとなります。組み合わせは<span class="org">自由</span>です。<br><span class="small">例）PETフィルムLサイズ1包み+白無地Sサイズ1包み</span></p>
</div>
<br>
<div class="go-cart"><a href="{{ route('cart.index') }}"><img src="{{ asset('img/icon_cart.png') }}" alt="カート">カゴをみる</a>　<a href="{{ route('order') }}"><img src="{{ asset('img/icon_bulk_order.png') }}" alt="消耗品一覧">まとめて購入</a></div>
<hr>

	<div class="products" id="muji"><!-- 白無地宅配袋(s) -->

		<div class="p-img">
		<img src="{{ asset('img/takuhai/shiromuji_s.png') }}" alt="白無地宅配袋(S)">
		</div>
		<div class="details">
			<p class="p-name">白無地宅配袋（S）</p>
			<p>260(巾)×330(丈)×80(マチ)+50(封)</p>
			<p class="sub-info">数量：1包（100枚）<br>
			単価：<span class="red">＠31.5円</span><br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both"><
			<p class="price">3,150円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="1" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option><option value="11">11</option><option value="12">12</option><option value="13">13</option><option value="14">14</option><option value="15">15</option><option value="16">16</option><option value="17">17</option><option value="18">18</option><option value="19">19</option><option value="20">20</option></select> 包 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products"><!-- 白無地宅配袋(L) -->

		<div class="p-img">
		<img src="{{ asset('img/takuhai/shiromuji_l.png') }}" alt="白無地宅配袋(L)">
		</div>
		<div class="details">
			<p class="p-name">白無地宅配袋（L）</p>
			<p>320(巾)×430(丈)×100(マチ)+50(封)</p>
			<p class="sub-info">数量：1包（100枚）<br>
			単価：<span class="red">＠39.5円</span><br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">3,950円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="2" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option><option value="11">11</option><option value="12">12</option><option value="13">13</option><option value="14">14</option><option value="15">15</option><option value="16">16</option><option value="17">17</option><option value="18">18</option><option value="19">19</option><option value="20">20</option></select> 包 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products" id="pet"><!-- PETフィルム貼宅配袋(S) -->

		<div class="p-img">
		<img src="{{ asset('img/takuhai/pet_s.png') }}" alt="PETフィルム貼宅配袋（S）">
		</div>
		<div class="details">
			<p class="p-name">PETフィルム貼宅配袋（S）</p>
			<p>260(巾)×330(丈)×80(マチ)+50(封)</p>
			<p class="sub-info">数量：1包（100枚）<br>
			単価：<span class="red">＠39円</span><br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">3,900円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="3" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option><option value="11">11</option><option value="12">12</option><option value="13">13</option><option value="14">14</option><option value="15">15</option><option value="16">16</option><option value="17">17</option><option value="18">18</option><option value="19">19</option><option value="20">20</option></select> 包 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

			</form>
		</div>
	</div>

	<div class="products"><!-- PETフィルム貼宅配袋(L) -->

		<div class="p-img">
		<img src="{{ asset('img/takuhai/pet_l.png') }}" alt="PETフィルム貼宅配袋（L）">
		</div>
		<div class="details">
			<p class="p-name">PETフィルム貼宅配袋（L）</p>
			<p>320(巾)×430(丈)×100(マチ)+50(封)</p>
			<p class="sub-info">数量：1包（100枚）<br>
			単価：<span class="red">＠48.5円</span><br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price">4,850円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="4" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option><option value="11">11</option><option value="12">12</option><option value="13">13</option><option value="14">14</option><option value="15">15</option><option value="16">16</option><option value="17">17</option><option value="18">18</option><option value="19">19</option><option value="20">20</option></select> 包 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">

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
		<p class="note">※ご注文について<br>
		宅配袋のご注文は２包からとなります。組み合わせは自由です。<br>
	<span style="font-weight:normal">例）PETフィルムLサイズ1包み+白無地Sサイズ1包み</span></p>
	<br>
	<p class="note">※配送について<br>
	宅配業者の中継により配送予定日に到着しない場合もございます。<br>
	時間指定は、承っておりません。予めご了承下さい。</p>
	<br>
	<p class="note">※お支払いについて<br>
	商品は、メーカー直送となります。請求書はメールにてご送付いたします。 <br>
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
