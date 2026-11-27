@extends('layouts.frontend')

@section('title', '会社案内｜ウィズキッドプロジェクト')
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
　<a href="{{ route('home') }}">ホーム</a> ＞ 会社案内
</div>

<div id="info"><!-- 会社案内 -->

<h2 class="both">｜会社案内</h2>

<table>
	<tr><th>会社名</th><td>有限会社ウィズキッドプロジェクト</td></tr>
	<tr><th>代表者</th><td>代表取締役　磯　奈美夫</td></tr>
	<tr><th>住所</th><td>〒113-0031　東京都文京区根津2-23-5</td></tr>
	<tr><th>TEL</th><td>03-3828-7253</td></tr>
	<tr><th>FAX</th><td>03-3828-7254</td></tr>
	<tr><th>MAIL</th><td><a href="mailto:info@wkp.co.jp">info@wkp.co.jp</a></td></tr>
	<tr><th>業務内容</th><td>各種印刷物の販売<br>OAサプライの販売<br>インターネットを利用した各種印刷物及びOAサプライの販売<br>webサイト企画・制作・運営</td></tr>
	<tr><th>創立</th><td>平成2年6月1日</td></tr>
	<tr><th>資本金</th><td>300万円</td></tr>
	<tr><th>取引銀行</th><td>りそな銀行　日暮里支店<br>みずほ銀行　根津支店<br>朝日信用金庫　根津支店</td></tr>
</table>



</div><!-- end#info -->
@endsection
