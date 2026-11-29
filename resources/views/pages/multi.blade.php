@extends('layouts.frontend')

@section('title', '安いA4プリンタ帳票 カット紙（マルチタイプ帳票）｜ウィズキッドプロジェクト')
@section('content_class', 'supplies')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/oa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/post.js') }}"></script>
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
    <script>
        $(function () {
            $('.popup-img').magnificPopup({ type: 'image' });
        });
    </script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ A4プリンタ帳票 カット紙（マルチタイプ帳票）
</div>

<div id="oa"><!-- A4プリンタ帳票 カット紙 -->

<p><img src="{{ asset('img/multi/multi_top.png') }}" width="600" height="140" alt="OA伝票（マルチタイプ帳票）" style="vertical-align:bottom"></p>

<nav id="oa">
<ul>
	<li><a href="#info">｜商品情報</a></li>
	<li><a href="#howto">｜ご注文方法</a></li>
	<li><a href="#order">｜ご注文</a></li>
	<li><a href="#before">｜ご注文の前に</a></li>
	<li><a href="#aboutpay">｜お支払いについて</a></li>
</ul>
</nav>

<p class="both catch">ミシン目入りのA4プリンタ帳票 カット紙（マルチタイプ帳票）各種タイプございます。<br class="none">穴付きタイプはそのままファイリングOK！</p>

<h2 id="info" class="both">｜商品情報</h2>

<p class="yellow-head">
<div style="background-color:#FFD464;padding:10px;border-bottom:2px solid gray;border-radius:5px;margin-bottom:10px">A4プリンタ帳票 カット紙（マルチタイプ帳票）は1箱(1,000枚) 3,900円〜　※税別</div></p>

<div class="p-info">
	<h3 class="blue-head">商品一覧</h3>
		<div class="p-list">
			<p class="border bold"><span class="listmark pink">&#9654;</span> 穴なしタイプ</p>
			<div class="p-left">
			<a href="{{ asset('img/multi/multi2.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_2_thum.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） 穴なし２分割"></a>
			<p class="bold">穴なし２分割＜白地＞</p>
			<p>A4サイズ<br>1箱(1,000枚)<span class="red bold">3,900円〜</span></p>
			<p><a href="#multi2" class="order">ご注文はこちら</a></p>
			</div>
			<div class="p-right">
			<a href="{{ asset('img/multi/multi3.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_3_thum.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） 穴なし３分割"></a>
			<p class="bold">穴なし3分割＜白地＞</p>
			<p>A4サイズ<br>1箱(1,000枚)<span class="red bold">3,900円〜</span></p>
			<p><a href="#multi3" class="order">ご注文はこちら</a></p>
			</div>
			
			<p class="border both bold"><span class="listmark pink">&#9654;</span> 穴付きタイプ</p>
			<div class="p-left">
			<a href="{{ asset('img/multi/multi4_2.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana4_2_thum.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ４穴２分割"></a>
			<p class="bold">４穴２分割＜白地＞</p>
			<p>A4サイズ<br>1箱(1,000枚)<span class="red bold">4,100円〜</span></p>
			<p><a href="#multi4" class="order">ご注文はこちら</a></p>
			</div>
			<div class="p-right">
			<a href="{{ asset('img/multi/multi4_2clr.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana4_2clr_thum.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ４穴２分割 カラー"></a>
			<p class="bold">４穴２分割＜カラー＞</p>
			<p>A4サイズ<br>1箱(1,000枚)<span class="red bold">5,100円〜</span></p>
			<p><a href="#multi4clr" class="order">ご注文はこちら</a></p>
			</div>
			<div class="p-left">
			<a href="{{ asset('img/multi/multi6_3.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana6_3_thum.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ６穴３分割"></a>
			<p class="bold">６穴３分割＜白地＞</p>
			<p>A4サイズ<br>1箱(1,000枚)<span class="red bold">4,100円〜</span></p>
			<p><a href="#multi6" class="order">ご注文はこちら</a></p>
			</div>
			<div class="p-right">
			<a href="{{ asset('img/multi/multi6_3clr.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana6_3clr_thum.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ６穴３分割 カラー"></a>
			<p class="bold">６穴３分割＜カラー＞</p>
			<p>A4サイズ<br>1箱(1,000枚)<span class="red bold">5,100円〜</span></p>
			<p><a href="#multi6clr" class="order">ご注文はこちら</a></p>
			</div>
			
		</div>
</div>

<div class="p-info both">
	<h3 class="blue-head">仕　様</h3>
		<ul>
			<li><span class="listmark pink">&#9654;</span> A4サイズ（マイクロミシン目入り）</li>
			<li><span class="listmark pink">&#9654;</span> 穴付き（4穴・6穴）／ 穴なし</li>
			<li><span class="listmark pink">&#9654;</span> 2分割／3分割</li>
			<li><span class="listmark pink">&#9654;</span> 白地／カラー</li>
			<li><span class="listmark pink">&#9654;</span> 坪量：64g/㎡(55kg) ／ 紙厚：80μ</li>
			<li><span class="listmark pink">&#9654;</span> スタンダードパック（1箱1,000枚入）</li>
			<li><span class="listmark pink">&#9654;</span> 業務用パック（1箱2,500枚入り）</li>
			<li><span class="listmark pink">&#9654;</span> コピー機・レーザープリンタ・インクジェットプリンタ対応</li>
		</ul>
</div>



<h2 id="howto" class="both">｜ご注文方法</h2>

<h3 class="subtitle">A4プリンタ帳票 カット紙（マルチタイプ帳票）ご注文の流れ</h3>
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
		<p><span class="pink bold">ご注文はPM12:00締切で翌日出荷、翌々日お届け予定となります。<br>
		北海道・青森・四国・中国・九州は、翌翌々（3日目）のお届け予定となります。</span><br>
		<span class="small">※郡部は、中継によりお届けが遅れる場合がございます。</span></p>
	</div>
	
	<div class="flow-head both">
	<h4>お支払い</h4>
	</div>
	
	<div class="detail">
		<p><span class="pink bold">商品到着後７日以内に郵便振替または銀行振込にてご入金をお願い致します。</span><br>
		<span class="small">※商品は、メーカー直送となります。請求書はメールにてご送付いたします。<br>※請求書の郵送ご希望の場合は、ご注文時にお申し付け下さい。</span></p>
	</div>

<h2 id="order" class="both">｜A4プリンタ帳票 カット紙（マルチタイプ帳票）のご注文</h2>

<div class="attention">
<p><img src="{{ asset('img/icon_box.png') }}" alt="">ご注文は<span class="org bold">１箱</span>から<span class="org bold">全国送料無料</span>です！<span class="small">（沖縄・離島除く）</span></p>
</div>
<br>
<div class="go-cart"><a href="{{ route('cart.index') }}"><img src="{{ asset('img/icon_cart.png') }}" alt="カート">カゴをみる</a>　<a href="{{ route('order') }}"><img src="{{ asset('img/icon_bulk_order.png') }}" alt="消耗品一覧">まとめて購入</a></div>
<hr>
	
	<div class="products" id="multi2"><!-- 穴なし２分割＜白地＞ -->
		
		<div class="p-img">
		<a href="{{ asset('img/multi/multi2.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_2_order.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） 穴なし２分割"></a>
		</div>
		<div class="details">
			<p>A4プリンタ帳票 カット紙（マルチタイプ帳票）</p>
			<p class="p-name">穴なし２分割＜白地＞</p>
			<p class="sub-info">数量：スタンダードパック(1,000枚／箱)<br>
			　　　業務用パック(2,500枚／箱)<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price"><span class="pack">スタンダードパック</span> 3,900円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="10" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
			<p class="price"><span class="pack">業務用パック</span> 7,300円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="11" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
		</div>
	</div>
	
	<div class="products" id="multi3"><!-- 穴なし３分割＜白地＞ -->
		
		<div class="p-img"><a href="{{ asset('img/multi/multi3.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_3_order.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） 穴なし３分割"></a></div>
		<div class="details">
			<p>A4プリンタ帳票 カット紙（マルチタイプ帳票）</p>
			<p class="p-name">穴なし３分割＜白地＞</p>
			<p class="sub-info">数量：スタンダードパック(1,000枚／箱)<br>
			　　　業務用パック(2,500枚／箱)<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price"><span class="pack">スタンダードパック</span> 3,900円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="12" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
			<p class="price"><span class="pack">業務用パック</span> 7,300円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="13" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
		</div>
	</div>
	
	<div class="products" id="multi4"><!-- ４穴２分割＜白地＞ -->
		
		<div class="p-img"><a href="{{ asset('img/multi/multi4_2.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana4_2_order.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ４穴２分割"></a></div>
		<div class="details">
			<p>A4プリンタ帳票 カット紙（マルチタイプ帳票）</p>
			<p class="p-name">４穴２分割＜白地＞</p>
			<p class="sub-info">数量：スタンダードパック(1,000枚／箱)<br>
			　　　業務用パック(2,500枚／箱)<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price"><span class="pack">スタンダードパック</span> 4,100円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="14" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
			<p class="price"><span class="pack">業務用パック</span> 7,900円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="15" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
		</div>
	</div>
	
	<div class="products" id="multi4clr"><!-- ４穴２分割＜カラー＞ -->
		
		<div class="p-img"><a href="{{ asset('img/multi/multi4_2clr.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana4_2clr_order.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ４穴２分割 カラー"></a></div>
		<div class="details">
			<p>A4プリンタ帳票 カット紙（マルチタイプ帳票）</p>
			<p class="p-name">４穴２分割＜カラー＞</p>
			<p class="sub-info">数量：スタンダードパック(1,000枚／箱)<br>
			　　　業務用パック(2,500枚／箱)<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price"><span class="pack">スタンダードパック</span> 5,100円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="16" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
			<p class="price"><span class="pack">業務用パック</span> 9,700円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="17" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
		</div>
	</div>
	
	<div class="products" id="multi6"><!-- ６穴３分割＜白地＞ -->
		
		<div class="p-img"><a href="{{ asset('img/multi/multi6_3.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana6_3_order.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ６穴３分割"></a></div>
		<div class="details">
			<p>A4プリンタ帳票 カット紙（マルチタイプ帳票）</p>
			<p class="p-name">６穴３分割＜白地＞</p>
			<p class="sub-info">数量：スタンダードパック(1,000枚／箱)<br>
			　　　業務用パック(2,500枚／箱)<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price"><span class="pack">スタンダードパック</span> 4,100円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="18" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
			<p class="price"><span class="pack">業務用パック</span> 7,900円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="19" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
		</div>
	</div>
	
	<div class="products" id="multi6clr"><!-- ６穴３分割＜カラー＞ -->
		
		<div class="p-img"><a href="{{ asset('img/multi/multi6_3clr.png') }}" class="popup-img"><img src="{{ asset('img/multi/multi_ana6_3clr_order.png') }}" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票） ６穴３分割 カラー"></a></div>
		<div class="details">
			<p>A4プリンタ帳票 カット紙（マルチタイプ帳票）</p>
			<p class="p-name">６穴３分割＜カラー＞</p>
			<p class="sub-info">数量：スタンダードパック(1,000枚／箱)<br>
			　　　業務用パック(2,500枚／箱)<br>
			送料：<span class="red">無料<span class="small">（沖縄・離島除く）</span></span></p>
		</div><!-- end.details -->
		<div class="add-cart both">
			<p class="price"><span class="pack">スタンダードパック</span> 5,100円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="20" />
			<select name="quantity"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select> 箱 <input type="image" value="カゴに入れる" onClick="doPostCart(this.form);" src="{{ asset('img/btn_add_cart.png') }}" width="160" height="33" style="vertical-align:middle">
			
			</form>
			<p class="price"><span class="pack">業務用パック</span> 9,700円<span class="small gry">（税別）</span></p>
			<form action="{{ route('cart.add') }}" method="POST">
			@csrf

			<input type="hidden" name="shohin_id" value="21" />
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

</div><!-- end#oa -->
@endsection
