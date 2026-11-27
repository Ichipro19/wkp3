@extends('layouts.frontend')

@section('title', '法令に基づく表記｜名刺印刷・封筒印刷のウィズキッドプロジェクト')
@section('content_class', 'Information')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/info.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ 法令に基づく表記
</div>

<div id="info"><!-- 法令に基づく表記 -->

<h2 class="both">｜法令に基づく表記</h2>

<table class="law">
	<tr><th>販売業者</th><td>Whiz Kid Project　有限会社ウィズキッドプロジェクト</td></tr>
	<tr><th>運営統括責任者</th><td>磯　奈美夫</td></tr>
	<tr><th>住所</th><td>〒113-0031　東京都文京区根津2-23-5</td></tr>
	<tr><th>電話番号</th><td>TEL 03-3828-7253　FAX03-3828-7254</td></tr>
	<tr><th>お問い合せ</th><td><a href="mailto:info@wkp.co.jp">info@wkp.co.jp</a></td></tr>
	<tr><th>商品代金以外の必要料金</th><td>消費税・振込手数料　※沖縄県・離島は、送料がかかります。</td></tr>
	<tr><th>「有料」「無料」の区分</th><td>「無料区分」<br>見積もり及び、各商品ページ内において「無料」と記載しているもの。但し、お客様のご要望により「有料」となる場合は、事前にご連絡いたします。<br><br>「有料区分」<br>名刺印刷・封筒印刷・印刷物は完全オーダー商品となりますので、ご発注後のお客様の都合による作業中止の場合。</td></tr>
	<tr><th>送料</th><td>
	・名刺印刷<br>全国一律￥370（税別） 6箱まで梱包可能です。6箱を超える場合は実費ご負担となります。<br>
	・封筒印刷・消耗品<br>全国送料無料です。（沖縄・離島除く）
	</td></tr>
	<tr><th>引き渡し時期</th><td>名刺印刷・封筒印刷、校了後約4営業日。（工場の混み具合により変わります。ご注文時に納期をご確認下さい。）<br>宅配袋、チェーンストア統一伝票は、即日出荷～5日。</td></tr>
	<tr><th>お支払い方法</th><td>後払い（郵便振替、銀行振込）<br>請求書到着後、1週間以内のお振込みを、お願いいたします。<br>※お買上が3万円を超える場合は、ご入金後の配送となりますので予めご了承下さい。<br>締め日・支払い日が決まっている場合は、前もってご連絡ください。</td></tr>
	<tr><th>お支払い期限</th><td>請求書発行日後7日以内</td></tr>
	<tr><th>返品について</th><td>商品不良以外でお客様の都合によるご返品はいたしかねます。<br>万一、 商品の不良または当方の配送ミスの際の送料は弊社で負担いたします。その場合、電話、メールで詳細をご連絡させていただきます。</td></tr>
	<tr><th>返品期限</th><td>商品到着後1週間以内にご連絡下さい。<br>ご連絡後、1週間以内にご返品下さい。それ以降は、返品には応じられません。また、ご返品は未開封の物に限ります。予めご了承下さい。</td></tr>
	<tr><th>返品送料</th><td>不良品、欠品等の場合は当社負担。それ以外はお客様のご負担。</td></tr>
</table>



</div><!-- end#info -->
@endsection
