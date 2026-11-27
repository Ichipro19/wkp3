@extends('layouts.frontend')

@section('title', 'ホームページ更新作業指示方法｜ウィズキッドプロジェクト')
@section('content_class', 'HomePage')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/hpflow2.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ 更新作業指示方法
</div>

<div id="hpflow2"><!-- 更新作業指示方法 -->

<p><img src="{{ asset('img/hp/hp_top.png') }}" width="600" height="140" alt="ホームページ更新" style="vertical-align:bottom"></p>

<nav id="hpflow2">
<ul>
	<li><a href="{{ route('page.show', ['page' => 'hp']) }}#hptop">｜ホームページ更新</a></li>
	<li><a href="{{ route('page.show', ['page' => 'hpflow']) }}#flow">｜ホームページ更新の流れ</a></li>
	<li><a href="#flow2">｜更新作業指示方法</a></li>
</ul>
</nav>

<p class="both catch">ホームページは「更新すること」が何よりも大切です。<br class="none">ウィズキッドプロジェクトは面倒な日々の更新作業を代行いたします。</p>

<h2 id="flow2" class="both">｜更新作業指示方法</h2>

<div class="attention">
<img src="{{ asset('img/hp/hp_icon_mf.png') }}" width="91" height="38" alt="">
<p>作業指示は<span class="pink">メール</span>または<span class="pink">FAX</span>でお願いします。<br class="none">原稿や画像はメールでご送付下さい。</p>
</div>

<h3 class="subtitle">メールでの指示方法</h3>
<hr class="subtitle">

<div class="howto">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_shijitext.png') }}" alt=""></div>
	<div class="content">
	<h4>少量のテキスト更新</h4>
	<p>文章の一部または数行ほどの変更は、修正箇所と変更内容をメールでご指示下さい。</p>
	<p class="pink bold">指示見本（一例）</p>
	<div class="example">http://www.wkp.co.jp/ask.html<br>「お問い合せ」ページの「営業時間：9時〜18時」を「営業時間：9時〜17時」に変更。</div>
	</div>
</div>

<div class="howto">
	<div class="icon"><img src="{{ asset('img/hp/hp_shijiphoto.png') }}" alt=""></div>
	<div class="content">
	<h4>少量の画像更新</h4>
	<p>１枚または数枚ほどの写真の変更は、修正箇所と変更内容をメールでご指示下さい。画像の送付もお願いします。</p>
	<p class="pink bold">指示見本（一例）</p>
	<div class="example">http://www.wkp.co.jp/about.html<br>「会社案内」ページの一番上、社屋外観写真を添付の写真に差替え。少し明るく補正して下さい。</div>
	</div>
</div>

<div class="howto">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_shijinews.png') }}" alt=""></div>
	<div class="content">
	<h4>ニュースなどの定期／不定期更新</h4>
	<p>下記の項目をメールでお送り下さい。</p>
	<p class="pink bold">・タイトル（例：○○キャンペーン開催中！）<br>・掲載内容の原稿<br>・掲載する画像など<br>・掲載期間</p>
	</div>
</div>

<h3 class="subtitle both">FAXでの指示方法</h3>
<hr class="subtitle">

<div class="howto">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_shijiasfax.png') }}" alt=""></div>
	<div class="content">
	<h4>変更箇所・更新ページが多い場合</h4>
	<p>下記の方法で指示書を作成しFAXでお送り下さい。</p>
	<p class="pink bold">1. 変更するページをプリントアウト。<br>2. 印刷したページに修正箇所の指示を手書きで直接記入。<br>3. FAXにて送信。</p>
	<br>
	<h4>変更箇所の文字数が多い場合</h4>
	<p>下記の方法で修正テキストは別途メールでお送り下さい。</p>
	<p class="pink bold">1. FAX指示書の修正箇所に番号をふりメール参照と記入。<br>2. 修正箇所の番号と修正内容のテキストをメールに入力。<br>3. FAX指示書とメールを送信。</p>
	</div>
</div>

<h3 class="subtitle both">新規ページ追加の指示方法</h3>
<hr class="subtitle">

<div class="howto">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_shijinewpg.png') }}" alt=""></div>
	<div class="content">
	<h4>新しいページを追加する場合</h4>
	<p>下記の項目をメールでお送り下さい。</p>
	<p class="pink bold">・簡単なページの概要<br>・ページのタイトル（例：○○キャンペーン開催中！）<br>・掲載内容の原稿<br>・掲載する画像など</p>
	<br>
	<p class="small">※大まかなレイアウトを手書きFAXまたはExcelデータなどでご指示いただければ作業がスムーズです。</p>
	</div>
</div>

<hr>

<div class="contact">
	<p>その他ご要望・ご不明点はお気軽にお問い合わせ下さい。</p>
	<p class="sub">ご相談・お見積りは無料です！</p>
	<p><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/hp/hp_btn_contact.png') }}" alt="お問い合わせ・お見積りはこちら"></a></p>
	<p class="tel">TEL 03-3828-7253</p>
</div>

</div><!-- end#hpflow2 -->
@endsection
