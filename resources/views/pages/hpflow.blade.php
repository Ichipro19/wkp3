@extends('layouts.frontend')

@section('title', 'ホームページ更新の流れ｜ＷＫＰは格安でＨＰ更新代行します')
@section('content_class', 'HomePage')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/hpflow.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ ホームページ更新の流れ
</div>

<div id="hpflow"><!-- ホームページ更新の流れ -->

<p><img src="{{ asset('img/hp/hp_top.png') }}" width="600" height="140" alt="ホームページ更新" style="vertical-align:bottom"></p>

<nav id="hpflow">
<ul>
	<li><a href="{{ route('page.show', ['page' => 'hp']) }}#hptop">｜ホームページ更新</a></li>
	<li><a href="#flow">｜ホームページ更新の流れ</a></li>
	<li><a href="{{ route('page.show', ['page' => 'hpflow2']) }}#flow2">｜更新作業指示方法</a></li>
</ul>
</nav>

<p class="both catch">ホームページは「更新すること」が何よりも大切です。<br class="none">ウィズキッドプロジェクトは面倒な日々の更新作業を代行いたします。</p>

<h2 id="flow" class="both">｜ホームページ更新の流れ</h2>

<h3 class="subtitle"><span class="flow-nb">1.</span>メールまたはお電話でお見積り依頼</h3>

<div class="up-flow">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_mitumori.png') }}" alt=""></div>
	<div class="content">
	<p class="bold">お見積りのご依頼を頂いたら、更新内容の打ち合わせをします。更新頻度や更新・修正内容をお聞きし、後日、お見積り金額をご提示いたします。</p>
	</div>
</div>

<p class="down">&#9660;</p>


<h3 class="subtitle both"><span class="flow-nb">2.</span>更新内容の原稿送付</h3>

<div class="up-flow">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_files.png') }}" alt=""></div>
	<div class="content">
	<p class="bold">お見積り金額にご了承頂けましたら、更新内容のテキストや画像、
簡単な指示書をご送付下さい。はじめてご依頼のお客様は、ご利用中のレンタルサーバー情報（FTP情報）もお願いします。</p>
	<p class="link"><img src="{{ asset('img/hp/hp_icon_arrow.png') }}" alt="" class="icon-arrow"><a href="{{ route('page.show', ['page' => 'hpflow2']) }}">更新作業指示方法</a></p>
	</div>
</div>

<p class="down">&#9660;</p>

<h3 class="subtitle both"><span class="flow-nb">3.</span>更新作業開始</h3>

<div class="up-flow">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_start.png') }}" alt=""></div>
	<div class="content">
	<p class="bold">ご指示頂いた内容でホームページを修正いたします。作業完了後、テストアップし、お客様には更新内容のご確認をお願いします。修正点がございましたら、再度ご指示下さい。</p>
	</div>
</div>

<p class="down">&#9660;</p>

<h3 class="subtitle both"><span class="flow-nb">4.</span>納品（更新完了）</h3>

<div class="up-flow">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_finish.png') }}" alt=""></div>
	<div class="content">
	<p class="bold">テストアップの内容に問題がなければ、本番アップいたします。
更新完了（本番アップ）にて納品となります。</p>
	</div>
</div>

<p class="down">&#9660;</p>

<h3 class="subtitle both"><span class="flow-nb">5.</span>お支払い</h3>

<div class="up-flow">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_pay.png') }}" alt=""></div>
	<div class="content">
	<p class="bold">メールにて請求書をご送付いたします。納品後7日以内に弊社指定口座にご入金をお願い致します。</p>
	<p class="link"><img src="{{ asset('img/hp/hp_icon_arrow.png') }}" alt="" class="icon-arrow"><a href="{{ route('page.show', ['page' => 'payment']) }}">お支払い方法</a></p>
	</div>
</div>

<div class="contact">
	<p>その他ご要望・ご不明点はお気軽にお問い合わせ下さい。</p>
	<p class="sub">ご相談・お見積りは無料です！</p>
	<p><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/hp/hp_btn_contact.png') }}" alt="お問い合わせ・お見積りはこちら"></a></p>
	<p class="tel">TEL 03-3828-7253</p>
</div>

</div><!-- end#hpflow -->
@endsection
