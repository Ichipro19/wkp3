@extends('layouts.frontend')

@section('title', '名刺印刷が安い！版下制作無料の格安名刺印刷ならウィズキッド')
@section('header_aside', '名刺印刷が安い！今なら名刺サンプル作成無料キャンペーン中です！版下制作無料！')
@section('content_class', 'printing')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/meishi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
@endpush

@push('scripts')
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
　<a href="{{ route('home') }}">ホーム</a> ＞ 名刺印刷
</div>

<div id="meishi"><!-- 名刺印刷 -->

<p><img src="{{ asset('img/meishi/meishi_top.png') }}" width="600" height="140" alt="名刺印刷" style="vertical-align:bottom"></p>

<nav id="meishi">
<ul>
	<li><a href="#list">｜商品一覧</a></li>
	<li><a href="#info">｜商品情報</a></li>
	<li><a href="#howto">｜ご注文方法</a></li>
	<li><a href="#order">｜ご注文</a></li>
	<li><a href="#before">｜ご注文の前に</a></li>
	<li><a href="#aboutpay">｜お支払いについて</a></li>
</ul>
</nav>

<p class="both catch">企業様オリジナルデザインをそのまま作成・版下データがなくてもOK！<br class="none">メール・FAXで簡単にご注文できます！</p>

<h2 id="list">｜名刺印刷　商品一覧</h2>
<div style="background-color:#FFD464;padding:10px;border-bottom:2px solid gray;border-radius:5px;margin-bottom:10px">高品質・激安の名刺印刷は１箱100枚入り1,250円〜　※税別</div></p>

<h3 class="products"><img src="{{ asset('img/meishi/bw_icon.png') }}" width="20" height="20" alt=""> モノクロ（黒１色）印刷</h3>

<div class="price"><span class="back">片面</span>　<span class="red">1,250円</span> ／ 100枚</div>
<div class="price"><span class="back">両面</span>　<span class="red">1,350円</span> ／ 100枚</div>

<h3 class="products both"><img src="{{ asset('img/meishi/color_icon.png') }}" width="20" height="20" alt=""> フルカラー（４色）印刷</h3>
<div class="price"><span class="back">片面</span>　<span class="red">1,450円</span> ／ 100枚</div>
<div class="price"><span class="back">両面</span>　<span class="red">1,800円</span> ／ 100枚</div>

<h3 class="products both"><img src="{{ asset('img/meishi/bw_icon.png') }}" width="20" height="20" alt=""> <img src="{{ asset('img/meishi/color_icon.png') }}" width="20" height="20" alt=""> フルカラー（４色）＋モノクロ（黒１色）印刷</h3>

<div class="price"><span class="back">両面</span>　<span class="red">1,550円</span> ／ 100枚</div>

<p><a href="{{ route('home') }}"><img src="{{ asset('img/banner_meishi.gif') }}" width="600px" height="160px" alt="名刺無料サンプルキャンペーン" style="border:1px solid #CCC"></a></p>

<p class="blue">仕上がり・質感をご確認いただけます。</p>
<div class="sample">
<img src="{{ asset('img/meishi/sample_bw.png') }}" width="172" height="104" alt="サンプルイメージ モノクロ"><br>
<img src="{{ asset('img/meishi/bw_icon.png') }}" width="14" height="14" alt=""> モノクロ（黒１色）
</div>
<div class="sample">
<img src="{{ asset('img/meishi/sample_color.png') }}" width="346" height="104" alt="サンプルイメージ フルカラー"><br>
<img src="{{ asset('img/meishi/color_icon.png') }}" width="14" height="14" alt=""> フルカラー（４色）
</div>

<p class="both contact">サンプルのお申し込み・お問い合わせはお気軽にどうぞ。</p>

<p class="contact-btn"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org">TEL 03-3828-7253</span></p>

<h2 id="info" class="both">｜名刺印刷　商品情報</h2>

<div class="p-info">
	<h3 class="blue-head">名刺印刷</h3>
		<ul>
			<li><span class="listmark blue">&#9654;</span> 片面 ／ 両面</li>
			<li><span class="listmark blue">&#9654;</span> モノクロ(黒１色） ／ フルカラー（４色）</li>
			<li><span class="listmark blue">&#9654;</span> オンデマンド</li>
			<li class="add small">※安いオフセット印刷も承っております。お気軽にお問い合わせ下さい。</li>
		</ul>
</div>

<div class="p-info both">
	@foreach (['TM' => ['縦型モノクロ', 6], 'TC' => ['縦型カラー', 6], 'YM' => ['横型モノクロ', 10], 'YC' => ['横型カラー', 10]] as $prefix => [$label, $count])
	<h3 class="blue-head">テンプレート<br />{{ $label }}</h3>
		<ul>
			<li>
				@for ($i = 1; $i <= $count; $i++)
					<span class="listmark blue">&#9654;</span> {{ $prefix }}{{ $i }}　<a href="{{ asset('img/lp/' . $prefix . $i . '.gif') }}" class="popup-img"><img src="{{ asset('img/lp/' . strtolower($prefix) . $i . '_s.gif') }}" alt="{{ $prefix }}{{ $i }}" style="border:1px solid #CCC"></a>@if ($i % 3 == 0 && $i < $count)<br />@elseif ($i < $count)　　@endif
				@endfor
			</li>
		</ul>
	@endforeach
</div>

<div class="p-info both">
	<h3 class="blue-head">取扱用紙</h3>
		<ul>
			<li><span class="listmark blue">&#9654;</span> ハート社：プライム　<a href="{{ asset('img/meishi/sample_prime.jpg') }}" class="popup-img"><img src="{{ asset('img/meishi/prime.png') }}" alt="プライムの色見本" style="vertical-align:bottom"></a>　／ホワイトプライム　<a href="{{ asset('img/meishi/sample_wprime.jpg') }}" class="popup-img"><img src="{{ asset('img/meishi/whiteprime.png') }}" alt="ホワイトプライムの色見本" style="vertical-align:bottom"></a></li><li class="add small">※ハート・山桜の名刺用の用紙もご用意できます。（別途お見積）</li>
		</ul>
</div>

<div class="p-info both">
	<h3 class="blue-head">特　典</h3>
		<ul>
			<li><span class="listmark blue">&#9654;</span> お使いの名刺をそのまま作成</li>
			<li><span class="listmark blue">&#9654;</span> 版下データ無料作成</li>
			<li><span class="listmark blue">&#9654;</span> 印刷サンプル・用紙サンプルあり</li>
			<li class="add small">※ロゴ･トレース等、内容により別途お見積させていただく場合がございます。<br>※書体は、ご用意できる似た書体での対応となります。<br>
			※送料：全国一律￥370（税別） 6箱まで梱包可能です。6箱を超える場合は実費ご負担となります。
			</li>
		</ul>
</div>

<h2 id="howto" class="both">｜名刺印刷　ご注文方法</h2>

<div class="easy-order">
<img src="{{ asset('img/icon_mf.png') }}" width="91" height="38" alt="">
<p>ご注文はカンタン！安心安全の<span class="org">メール</span>または<span class="org">FAX</span>でOK！<br class="none">ウェブ上での操作はありません！</p>
</div>

<h3 class="subtitle both">新規のご注文</h3>
<hr class="subtitle">

	<h4 class="blue-head">データ作成</h4>
	<div class="detail">
		<p>テンプレートから作成する場合</p>
			<p class="blue">上記テンプレートのうちご希望の番号をメールまたはFAXでご送付ください。</p>
			<br>
		<p>お使いの名刺をそのまま作成する場合</p>
			<p class="blue">見本の名刺をメールまたはご郵送ください。</p>
			<br>
		<p>新規デザインで作成する場合</p>
			<p class="blue">作成イメージをメールまたはFAXでご送付ください。</p>
			<br>
		<div class="mb-color">
		<p style="padding-bottom:6px"><span class="listmark org">&#9654;</span> 見本・データご送付先</p>
			<p class="send"><img src="{{ asset('img/meishi/icon_post.png') }}" alt="" class="icon"></p><p class="org">〒113-0031 東京都文京区根津2-23-5<br>有限会社ウィズキッドプロジェクト　名刺印刷係り宛</p>
			<p class="send both"><img src="{{ asset('img/meishi/icon_email.png') }}" alt="" class="icon"></p><p style="margin-top:8px"><a href="mailto:meishiorder@wkp.co.jp?subject=デザインイメージ添付&amp;body=----------------------------------------------%0d%0a%0d%0a%0d%0a■会社名：%0d%0a%0d%0a■お名前：%0d%0a%0d%0a■連絡先：%0d%0a■連絡事項：%0d%0a%0d%0a%0d%0a%0d%0a----------------------------------------------%0d%0a※デザインイメージデータを添付後、送信して下さい。">meishiorder@wkp.co.jp</a></p>
			<p class="send both" style="margin-top:8px"><img src="{{ asset('img/meishi/icon_fax.png') }}" alt="" class="icon"></p><p class="org" style="margin-top:20px">FAX 03-3828-7254</p>
			</div>
	</div>


<h3 class="subtitle both">リピート（再版）のご注文</h3>
<hr class="subtitle">
<p class="bold">2回目以降はさらにカンタン！<span class="org bold">メール</span>または<span class="org bold">FAX</span>で再版のご連絡をいただくだけ！</p>
<br>

	<h4 class="blue-head">データ修正</h4>
		<div class="detail">
		<p>変更箇所がある場合は、ご注文時にご指示ください。</p>
			<p class="blue small">Microsoft Excel・Word等のリストデータのご入校も承ります。<p>
		</div>

<h3 class="subtitle both">名刺印刷の納期</h3>
<hr class="subtitle">

<p class="blue bold">校了後、中１日（営業日）で出荷いたします。</p>
<br>

	<h4 class="blue-head">新規</h4>
		<div class="detail">
		<p>名刺データ制作・校正スケジュールによりご相談させていただきます。</p>
		</div>
		
	<h4 class="blue-head both">リピート</h4>
		<div class="detail">
		<p>名刺データに修正がまったくない場合は、中1日（営業日）にて出荷いたします。</p>
		</div>

<p class="both org bold">お急ぎの場合は、お気軽にお申し付け下さい。各支店・営業所宛直送いたします。</p>
<br>

<h2 id="order">｜名刺印刷のご注文</h2>

<table class="meishi-order" summary="名刺印刷のご注文">
	<tr>
		<th>ご新規</th>
		<td>まずは名刺サンプル・作成イメージをご送付ください。<br>版下データがなくてもこちらで作成します（無料）。<br>
		<p class="bold" style="margin:6px 0;"><span class="listmark org">&#9654;</span> 見本・データご送付先</p>
			<p class="send"><img src="{{ asset('img/meishi/icon_post.png') }}" alt="" class="icon"></p><p class="org bold">〒113-0031 東京都文京区根津2-23-5<br>有限会社ウィズキッドプロジェクト　名刺印刷係り宛</p>
			<p class="send both"><img src="{{ asset('img/meishi/icon_email.png') }}" alt="" style="vertical-align:bottom" class="icon"></p><p style="margin-top:8px"><a href="mailto:meishiorder@wkp.co.jp?subject=デザインイメージ添付&amp;body=----------------------------------------------%0d%0a%0d%0a%0d%0a■会社名：%0d%0a%0d%0a■お名前：%0d%0a%0d%0a■連絡先：%0d%0a■連絡事項：%0d%0a%0d%0a%0d%0a%0d%0a----------------------------------------------%0d%0a※デザインイメージデータを添付後、送信して下さい。">meishiorder@wkp.co.jp</a></p>
			<p class="send both" style="margin-top:8px"><img src="{{ asset('img/meishi/icon_fax.png') }}" alt="" style="vertical-align:bottom" class="icon"></p><p class="org bold" style="margin-top:20px">FAX 03-3828-7254</p></td>
	</tr>
	<tr>
		<th>リピート</th>
		<td>
		基本データ作成後のご注文はこちらから。<br>
		<span class="listmark org">&#9654;</span> <span class="small"><a href="{{ asset('pdf/meishi_howtomail.pdf') }}">メールでのご注文方法</a></span>　<br class="mb"><span class="listmark org">&#9654;</span> <span class="small"><a href="{{ asset('pdf/meishi_howtofax.pdf') }}">FAXでのご注文方法</a></span>
		<div class="mailfax">
			<a href="mailto:meishiorder@wkp.co.jp?subject=名刺注文&amp;body=◎注文数：1箱%0d%0a%0d%0a----------------------------------------------%0d%0a%0d%0a%0d%0a■会社名：%0d%0a%0d%0a■お名前：%0d%0a%0d%0a※変更がある場合のみご記入下さい。%0d%0a■部署：%0d%0a%0d%0a■役職：%0d%0a%0d%0a■ルビ（ローマ字）：%0d%0a%0d%0a■住所：%0d%0a%0d%0a■ＴＥＬ：%0d%0a%0d%0a■ＦＡＸ：%0d%0a%0d%0a■e-mail：%0d%0a%0d%0a■携帯：%0d%0a%0d%0a■連絡事項：%0d%0a%0d%0a%0d%0a----------------------------------------------%0d%0a※初めてご注文の方は、ご利用いただけません。%0d%0a%20%20まずはお問合せ下さい。TEL：03-3828-7253"><img src="{{ asset('img/meishi/ordermail.png') }}" width="180" height="64" alt="メールでのご注文"></a><br>
			<img src="{{ asset('img/meishi/orderfax.png') }}" style="padding-top:8px" alt="FAXでのご注文"><br>
			<span class="org faxnb">03-3828-7254</span>
		</div>
		<div class="faxdl">
			<a href="{{ asset('pdf/meishi_order.pdf') }}"><img src="{{ asset('img/meishi/orderfaxdl.png') }}" alt="FAX注文書ダウンロード"></a>
		</div>
		</td>
</table>

<h3 class="subtitle both" id="before">ご注文前にご確認ください</h3>
<hr class="subtitle">
	
	<div class="order-before">
		<p class="note">※データ作成は、ロゴ･トレース等、内容により別途お見積させていただく場合がございます。<br>
	※書体は、ご用意できる似た書体での対応となります。<br>
	※印刷および断裁の際に、0.5mm～1mmのズレが生じる場合がございます。<br>
	※ベタ印刷部分が多い場合、印刷ムラが発生する場合がございます。<br>
	※名刺印刷は、オンデマンドとなります。オフセット印刷とは異なります。<br>
	※配送は、全国一律￥370（税別） 6箱まで梱包可能です。6箱を超える場合は実費ご負担となります。<br>
	※商品の特性（受注生産）上、返品及び交換は原則的にお受けできません。 <br>
	　商品の不良など当店理由による返品・交換につきましては着払いにてご返送ください。 <br>
	　上記の理由による返品、交換は商品到着の日から7日以内にお願い致します。</p>
	<br>
		<div class="contact-before">
		<p class="mailtel"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org bold">TEL 03-3828-7253</span></p>
		<p>ご不明な点はお気軽にお問い合わせください。<br class="none">営業担当が対応させていただきます。</p>
		</div>
	</div>

</div><!-- end#meishi -->
@endsection
