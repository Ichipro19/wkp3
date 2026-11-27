@extends('layouts.frontend')

@section('title', '安い封筒印刷｜版下制作無料の安い封筒印刷ならウィズキッド')
@section('content_class', 'printing')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/futou.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <style>
        #orderModalOverlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 9999; }
        #orderModal { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 90%; max-width: 600px; box-sizing: border-box; max-height: 90vh; overflow-y: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3); z-index: 10000; }
        #orderModal h3 { margin-top: 0; border-bottom: 2px solid #333; padding-bottom: 10px; }
        #orderModal .modal-body { margin: 15px 0; font-size: 14px; line-height: 1.6; }
        #orderModal .copy-container { position: relative; }
        #orderModal textarea { width: 100%; height: 200px; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; font-size: 13px; box-sizing: border-box; resize: vertical; }
        #orderModal .btn-copy { position: absolute; top: 15px; right: 5px; padding: 5px 10px; background: #eee; border: 1px solid #ccc; border-radius: 4px; cursor: pointer; font-size: 12px; }
        #orderModal .copy-msg { display: none; position: absolute; top: -25px; right: 5px; background: #333; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        #orderModal .btn-close { display: block; width: 100px; margin: 10px auto 0; padding: 8px; background: #666; color: #fff; text-align: center; text-decoration: none; border-radius: 4px; }
        #orderModal .btn-mailto { display: block; margin-top: 15px; padding: 10px; background: #f8f8f8; border: 1px dashed #333; text-align: center; color: #0066cc; font-weight: bold; text-decoration: none; }
        #orderModal .btn-copy:hover, #orderModal .btn-mailto:hover { background: #ddd; }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
    <script>
        $(function () {
            $('.envelope-order-mail').on('click', function (event) {
                event.preventDefault();
                var mailto = $(this).attr('href');
                $('#modalMailContent').val('【宛先】\norder@wkp.co.jp\n\n【件名】\n封筒印刷ご注文の件\n\n【本文】\n');
                $('#modalMailtoLink').attr('href', mailto);
                $('#orderModalOverlay').fadeIn();
            });
            $('#orderModalOverlay, #orderModal .btn-close').on('click', function (event) {
                if (event.target === this) $('#orderModalOverlay').fadeOut();
            });
            $('#orderModal .btn-copy').on('click', function () {
                var text = document.getElementById('modalMailContent');
                text.select();
                text.setSelectionRange(0, 99999);
                if (document.execCommand('copy')) $('.copy-msg').fadeIn().delay(1000).fadeOut();
            });
        });
    </script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ 封筒印刷
</div>

<div id="futou"><!-- 封筒印刷 -->

<p><img src="{{ asset('img/futou/futou_top.png') }}" width="600" height="140" alt="封筒印刷" style="vertical-align:bottom"></p>

<nav id="futou">
<ul>
	<li><a href="#list">｜商品一覧</a></li>
	<li><a href="#info">｜商品情報</a></li>
	<li><a href="#howto">｜ご注文方法</a></li>
	<li><a href="#order">｜ご注文</a></li>
	<li><a href="#before">｜ご注文の前に</a></li>
	<li><a href="#aboutpay">｜お支払いについて</a></li>
</ul>
</nav>

<p class="both catch">企業様オリジナルデザインをそのまま作成・版下データがなくてもOK！<br class="none">メール・FAXで簡単にご注文できます！<br class="none">水をはじいて中身を守る「撥水封筒」新発売！</p>

<h2 id="list">｜商品一覧</h2>
<div style="background-color:#FFD464;padding:10px;border-bottom:2px solid gray;border-radius:5px;margin-bottom:10px">封筒＋印刷</div></p>

<div class="products p-left"><!-- 長３封筒 -->
	<h3>長３封筒<span class="red small bold"></h3>
	<div class="futou">
		<img src="{{ asset('img/futou/naga3.png') }}" width="80" height="auto" alt="">
		<p><span class="bold">A4三折が縦に入ります</span><br>
		定形（120×235mm）</p>
	</div>
	<div class="both color">
		<img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="">選べる印刷色（11色）<br>
		<img src="{{ asset('img/futou/icon_fullcolor.png') }}" width="12" height="auto" alt="">フルカラー印刷<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）<br>
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_naga3']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" class="left"  alt="詳細はこちら"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" class="right" alt="注文する"></a>
	</div>
</div>

<div class="products p-right"><!-- 長３窓封筒 -->
	<h3>長３窓封筒</h3>
	<div class="futou">
		<img src="{{ asset('img/futou/naga3mado.png') }}" width="80" height="auto" alt="">
		<p><span class="bold">A4三折が縦に入ります</span><br>
		定形（120×235mm）<br>窓（90×45mm）</p>
	</div>
	<div class="both color">
		<img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="">選べる印刷色（11色）<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）<br>
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_naga3mado']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" class="left" alt="詳細はこちら"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" class="right" alt="注文する"></a>
	</div>
</div>

<div class="products p-left"><!-- 洋長3封筒 -->
	<h3>洋長３封筒<span class="red small bold"></h3>
	<div class="futou">
		<img src="{{ asset('img/futou/yonaga3.png') }}" width="80" height="auto" alt="">
		<p><span class="bold">A4三折が横に入ります</span><br>
		定形（235×120mm）</p>
	</div>
	<div class="both color">
		<img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="">選べる印刷色（11色）<br>
		<img src="{{ asset('img/futou/icon_fullcolor.png') }}" width="12" height="auto" alt="">フルカラー印刷<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）<br>
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_yonaga3']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" class="left" alt="詳細はこちら"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" class="right" alt="注文する"></a>
	</div>
</div>

<div class="products p-right"><!-- 角2封筒 -->
	<h3>角２封筒<span class="red small bold"></h3>
	<div class="futou">
		<img src="{{ asset('img/futou/kaku2.png') }}" width="60" height="auto" alt="">
		<p><span class="bold">A4が縦に入ります</span><br>
		定形外（240×332mm）</p>
	</div>
	<div class="both color">
		<img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="">選べる印刷色（11色）<br>
		<img src="{{ asset('img/futou/icon_fullcolor.png') }}" width="12" height="auto" alt="">フルカラー印刷<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_kaku2']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" alt="詳細はこちら" class="left"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" alt="注文する" class="right"></a>
	</div>
</div>

<div class="products p-left"><!-- 角8封筒（給与・月謝） -->
	<h3>角８封筒（給与・月謝）</h3>
	<div class="futou"><img src="{{ asset('img/futou/kaku8.png') }}" width="60" height="auto"  alt="">
		<p><span class="bold">Ｂ5三折が縦に入ります</span><br>
		定形（119×197mm）</p>
	</div>
	<div class="both color">
		<img src="{{ asset('img/futou/icon_color.png') }}" width="12" height="auto" alt="">選べる印刷色（11色）<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_kaku8']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" alt="詳細はこちら" class="left"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" alt="注文する" class="right"></a>
	</div>
</div>

<div class="products p-right"><!-- 角A3封筒 -->
	<h3>角A3封筒</h3>
	<div class="futou">
		<img src="{{ asset('img/futou/kakua3.png') }}" width="60" height="auto" alt="">
		<p><span class="bold">A3が縦に入ります</span><br>
		定形外（340×445mm）</p>
	</div>
	<div class="color">
		<img src="{{ asset('img/futou/icon_bkcolor.png') }}" width="12" height="auto" alt="">黒色印刷<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）<br>
		※選べる印刷色は非対応
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_kakua3']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" alt="詳細はこちら" class="left"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" alt="注文する" class="right"></a>
	</div>
</div>

<div class="products p-left"><!-- 角2保存袋 -->
	<h3>角２保存袋</h3>
	<div class="futou">
		<img src="{{ asset('img/futou/kaku2hozon.png') }}" width="60" height="auto" alt="">
		<p><span class="bold">A4が縦に入ります</span><br>
		定形外（250×34×342mm）<br>
		丸タック･紐付</p>
	</div>
	<div class="both color">
		<img src="{{ asset('img/futou/icon_bkcolor.png') }}" width="12" height="auto" alt="">黒色印刷<br>
		<img src="{{ asset('img/futou/icon_ordercolor.png') }}" width="12" height="auto" alt="">オーダー印刷色（そっくり印刷色）<br>
		※選べる印刷色は非対応
	</div>
	<div class="link">
		<a href="{{ route('page.show', ['page' => 'futou_kaku2hozon']) }}"><img src="{{ asset('img/futou/btn_detailhere.png') }}" width="120" height="auto" alt="詳細はこちら" class="left"></a><a href="#order"><img src="{{ asset('img/futou/btn_order.png') }}" width="120" height="auto" alt="注文する" class="right"></a>
	</div>
</div>

<p class="both yellow-head"><br><img src="{{ asset('img/futou/subtitle_2.png') }}" width="380" height="30" alt="別注封筒・手提げ袋、オーダー承ります！"></p>

<p class="contact">お見積りは無料です。お気軽にお問い合わせ下さい。</p>

<p class="contact-btn"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org">TEL 03-3828-7253</span></p>

<h2 id="info" class="both">｜商品情報</h2>

<div class="p-info">
	<h3 class="blue-head">印　刷</h3>
		<ul>
			<li><span class="listmark blue">&#9654;</span> オフセット印刷機 ／ 最新鋭オンデマンド印刷機<br><span class="add small">※印刷方式につきましては、弊社におまかせ下さい。</span></li>
			<li><span class="listmark blue">&#9654;</span> モノクロ(黒１色） ／ フルカラー（４色）</li>
			<li><span class="listmark blue">&#9654;</span> 選べる印刷色（11色）<br>
			<img src="{{ asset('img/futou/eraberu_sample.png') }}" width="376" height="140" alt="選べる印刷色のサンプル"><br>
			</li>
			<li><span class="listmark blue">&#9654;</span> オーダー印刷色（そっくり印刷色）<br><span class="add small">※＋1,000円が別途掛かります。（角2保存袋除く）<br>※全ての商品が対象となります。各商品の詳細をご覧下さい。<br>※DIC指定もしくは、色サンプルをご郵送下さい。</span></li>
		</ul>
</div>

<div class="p-info both">
	<h3 class="blue-head">封筒用紙</h3>
		<ul>
			<li><img src="{{ asset('img/futou/youshi_sample.png') }}" width="384" height="280" alt="封筒用紙の色見本"><br><span class="add small">※封筒のタイプによりご用意できない色もございます。</span></li>
		</ul>
</div>

<div class="p-info both">
	<h3 class="blue-head">特　典</h3>
		<ul>
			<li><span class="listmark blue">&#9654;</span> お使いの封筒をそのまま作成</li>
			<li><span class="listmark blue">&#9654;</span> 版下データ無料作成</li>
			<li><span class="listmark blue">&#9654;</span> 無料オプション</li>
			<li><span class="listmark blue">&#9654;</span> 全国送料無料<span style="font-weight:normal">（沖縄・離島除く）</span></li>
			<li class="add small">※ロゴ･トレース等、内容により別途お見積させていただく場合がございます。<br>※書体は、ご用意できる似た書体での対応となります。</li>
		</ul>
</div>

<h2 id="howto" class="both">｜ご注文方法</h2>

<div class="easy-order">
<img src="{{ asset('img/icon_mf.png') }}" width="91" height="38" alt="">
<p>ご注文はカンタン！安心安全の<span class="org">メール</span>または<span class="org">FAX</span>でOK！<br class="none">ウェブ上での操作はありません！</p>
</div>

<h3 class="subtitle both">封筒印刷の流れ</h3>
<hr class="subtitle">

	<div class="flow-head">
	<h4>お申し込み</h4><span class="blue f-allow">&#9660;</span>
	</div>
	
	<div class="detail">
		<p style="border-top:none"><span class="org bold">メール</span>または<span class="org bold">FAX・お電話</span>でお申し込み下さい。<br>
		<span style="font-weight:normal">弊社担当がデザインなどについて折り返しお電話させていただいます。</span></p>
	</div>
	
	<div class="flow-head both">
	<h4>データ作成</h4><span class="blue f-allow">&#9660;</span>
	</div>
	
	<div class="detail">
		<p>【お使いの封筒をそのまま作成する場合】<br>
		<span class="blue bold">現物の封筒を弊社宛にご郵送またはスキャンデータをメールに添付して下さい。</span></p>
		<p>【新規デザインで作成する場合】<br>
		<span class="blue bold">作成イメージをメールまたはFAXでご送付下さい。</span></p>
		<p>【見本・データご送付先】<br>
		<span class="send"><img src="{{ asset('img/meishi/icon_post.png') }}" alt="" class="icon"></span><span class="org bold">〒113-0031 東京都文京区根津2-23-5<br>有限会社ウィズキッドプロジェクト　封筒印刷係り宛</span><br>
			<span class="send both"><img src="{{ asset('img/meishi/icon_email.png') }}" alt="" class="icon"></span><span style="line-height:32px"><a class="envelope-order-mail" href="mailto:order@wkp.co.jp?subject=封筒印刷ご注文の件">order@wkp.co.jp</a></span><br>
			<span class="send both"><img src="{{ asset('img/meishi/icon_fax.png') }}" alt="" class="icon"></span><span class="org bold" style="line-height:44px">FAX 03-3828-7254</span></p>
	</div>
	
	<div class="flow-head both">
	<h4>データ確認</h4><span class="blue f-allow">&#9660;</span>
	</div>
	
	<div class="detail">
		<p>メールまたはFAXにて完成データを送信します。<br>
		お客様に確認していただきOKであれば印刷に入ります。<br>
		修正箇所がございましたらお知らせ下さい。<br>
		<span class="small">※恐れ入りますが修正内容は具体的にお願いします。</span></p>
	</div>
	
	<div class="flow-head both">
	<h4>印　刷</h4><span class="blue f-allow">&#9660;</span>
	</div>
	
	<div class="detail">
		<p>版下データ完成後（校了）印刷に入ります。<br>
		<span class="blue bold">オーダー印刷色の場合は、必ず見本をご郵送いただくかDICカラーなどでの指定をお願いします。</span><br>
		<span class="small">※印刷技術上、色合いが若干異なることがございます。予めご了承下さい。</span></p>
	</div>
	
	<div class="flow-head both">
	<h4>納　品</h4>
	</div>
	
	<div class="detail">
		<p>版下データ完成後（校了）3〜４営業日<br><span style="font-weight:normal">（データ確認時にご確認ください）</span><br>
		<span class="org bold">特急印刷にも対応いたします。お気軽にお申し付け下さい。</span></p>
	</div>

<h2 id="order" class="both">｜封筒印刷のご注文</h2>

<h3 class="subtitle">ご注文からお支払いまでの流れ</h3>
<hr class="subtitle">

<p><img src="{{ asset('img/futou/futou_flow.png') }}" alt="1.お申し込み 2.データ作成 3.印刷 4.発送 5.お支払い"></p>

<table class="futou-order" summary="名刺印刷のご注文">
	<tr>
		<th>ご新規</th>
		<td>まずは封筒サンプル・作成イメージをご送付ください。<br>版下データがなくてもこちらで作成します（無料）。<br>
		<p class="bold" style="margin:6px 0;"><span class="listmark org">&#9654;</span> 見本・データご送付先</p>
			<p class="send"><img src="{{ asset('img/meishi/icon_post.png') }}" alt="" class="icon"></p><p class="org bold">〒113-0031 東京都文京区根津2-23-5<br>有限会社ウィズキッドプロジェクト　封筒印刷係り宛</p>
			<p class="send both"><img src="{{ asset('img/meishi/icon_email.png') }}" alt="" style="vertical-align:bottom" class="icon"></p><p style="margin-top:8px"><a class="envelope-order-mail" href="mailto:order@wkp.co.jp?subject=封筒印刷ご注文の件">order@wkp.co.jp</a></p>
			<p class="send both" style="margin-top:8px"><img src="{{ asset('img/meishi/icon_fax.png') }}" alt="" style="vertical-align:bottom" class="icon"></p><p class="org bold" style="margin-top:20px">FAX 03-3828-7254</p></td>
	</tr>
	<tr>
		<th>リピート</th>
		<td>
		2回目以降はさらにカンタン！<br>
		<span class="org bold">メール</span>または<span class="org bold">FAX</span>で再版のご連絡をいただくだけ！
		<div class="mailfax">
			<a class="envelope-order-mail" href="mailto:order@wkp.co.jp?subject=封筒印刷ご注文の件"><img src="{{ asset('img/meishi/ordermail.png') }}" width="180" height="64" alt="メールでのご注文"></a><br>
			<img src="{{ asset('img/meishi/orderfax.png') }}" alt="FAXでのご注文" style="padding-top:8px"><br>
			<span class="org faxnb">03-3828-7254</span>
		</div>
		</td>
</table>

<h3 class="subtitle both" id="before">ご注文前にご確認ください</h3>
<hr class="subtitle">
	
	<div class="order-before">
		<p class="note">※データ作成は、ロゴ･トレース等、内容により別途お見積させていただく場合がございます。<br>
		※書体は、ご用意できる似た書体での対応となります。</p>
		<br>	
		<p class="note">※「印刷色についての注意点」<br>
		1.封筒本体の色味・紙質、お客様のPCモニターや出力の環境により仕上がりのイメージに誤差が生じる場合もございます。<br>
		2.ＤＩＣでご指定された場合も仕上がりと誤差が生じる場合もございます。<br>
		3.封筒本体の紙色、紙質の違いにより再現が困難な場合もございます。<br>
		4.金・銀・蛍光色など対応できない色もございます。</p>
		<br>
		<p class="note">※商品の特性（受注生産）上、返品及び交換は原則的にお受けできません。<br>
		商品の不良など当店理由による返品・交換につきましては着払いにてご返送下さい。<br>
		上記の理由による返品、交換は商品到着の日から7日以内にお願い致します。</p>
		<br>
		<p class="note">※小ロットオンデマンド印刷について <br>
		オンデマンド印刷は、4色で印刷できるので多色刷り・小部数には、 コストパフォーマンス的に適した印刷方法ですが、 高温で圧を掛けてローラーを通る為、 封筒は、若干のロールと封筒の貼り合せ部分がアイロンを掛けたように表にスジのように出る場合がございます。</p>
		<br>
		<p class="note">※3万円を超えるお買い上げの場合は、ご入金確認後の印刷となります。<br>
		<br>
		上記ご了承上ご注文下さい。</p>
	<br>
		<div class="contact-before">
		<p class="mailtel"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="org bold">TEL 03-3828-7253</span></p>
		<p>ご不明な点はお気軽にお問い合わせください。<br class="none">営業担当が対応させていただきます。</p>
		</div>
	</div>

</div><!-- end#futou -->
<div id="orderModalOverlay">
    <div id="orderModal" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
        <h3 id="orderModalTitle">メール注文のご案内</h3>
        <div class="modal-body">
            以下のご注文内容をご利用のメールソフトに貼り付けて、必要事項をご記入の上、ご注文ください。<br>
            <div class="copy-container">
                <span class="copy-msg">コピーしました</span>
                <button type="button" class="btn-copy">コピー</button>
                <textarea id="modalMailContent" readonly onclick="this.select();"></textarea>
            </div>
            <p class="small">※上のテキストエリア内をクリックすると全選択されます。</p>
            <a href="#" id="modalMailtoLink" class="btn-mailto">ご利用PCの既定のメールソフトに自動入力するにはこちらをクリックしてください</a>
        </div>
        <button type="button" class="btn-close">閉じる</button>
    </div>
</div>
@endsection
