@extends('layouts.frontend')

@section('title', 'ホームページ更新｜ＷＫＰは格安でＨＰ更新代行します')
@section('content_class', 'HomePage')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/hp.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/smoothScroll.js') }}"></script>
    <script src="{{ asset('js/popup.js') }}"></script>
@endpush

@section('content')
<!-- 600px -->

<div id="bread">
　<a href="{{ route('home') }}">ホーム</a> ＞ ホームページ更新
</div>

<div id="hp"><!-- ホームページ更新 -->

<p><img src="{{ asset('img/hp/hp_top.png') }}" width="600" height="140" alt="ホームページ更新" style="vertical-align:bottom"></p>

<nav id="hp">
<ul>
	<li><a href="#hptop">｜ホームページ更新</a></li>
	<li><a href="{{ route('page.show', ['page' => 'hpflow']) }}#flow">｜ホームページ更新の流れ</a></li>
	<li><a href="{{ route('page.show', ['page' => 'hpflow2']) }}#flow2">｜更新作業指示方法</a></li>
</ul>
</nav>

<p class="both catch">ホームページは「更新すること」が何よりも大切です。<br class="none">ウィズキッドプロジェクトは面倒な日々の更新作業を代行いたします。</p>

<h2 id="hptop" class="both">｜ホームページ更新</h2>

<h3 class="subtitle">更新のメリット</h3>
<hr class="subtitle">

	<p class="merit">ホームページは開設したものの、更新されずそのまま放置されていませんか？<br class="none">情報やデザインは古くないですか？ホームページは会社やお店の大切な窓口です。<br class="none">新しい情報を発信し定期的に更新されるホームページは企業イメージを高めます。<br>しかしながら、継続的な更新作業は大変なのも事実。。。</p>
	
	<p class="center"><img src="{{ asset('img/hp/hp_nai3.png') }}" alt="更新作業イメージ"></p>
	
	<p class="merit">など、お困りではないですか？</p>

<div class="wkp">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_flesh.png') }}" alt=""></div>
	<div class="works">
	<p class="bold">ウィズキッドプロジェクトは、ちょっとした更新からサイトのリニューアルまで柔軟に対応します。</p>
	</div>
</div>

<div class="point">

	<div class="pink-box">
		<h4>既存サイト<br>対応OK</h4>
		<p>現行のサイトに対応します。他社が制作したサイトでも問題ありません。</p>
	</div>
	
	<div class="pink-box">
		<h4>スマホサイト<br>対応OK</h4>
		<p>レスポンシブWEBデザインによりスマホやタブレットなどのデバイスにも対応します。</p>
	</div>
	
	<div class="pink-box">
		<h4>ご予算の<br>ご相談OK</h4>
		<p>ご予算に応じた作業内容をご提案させていただきます。ご相談・お見積りは無料です。</p>
	</div>
	
</div>

<h3 class="subtitle both">更新作業</h3>
<hr class="subtitle">

<div class="update-works left">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_text.png') }}" alt=""></div>
	<div class="content">
	<h4>テキストの更新</h4>
	<p>部分的な文章の修正、原稿の追加など。</p>
	</div>
</div>

<div class="update-works right">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_photo.png') }}" alt=""></div>
	<div class="content">
	<h4>写真の差替え</h4>
	<p>掲載中の写真を新しい写真に差替え。</p>
	</div>
</div>

<div class="update-works left">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_update.png') }}" alt=""></div>
	<div class="content">
	<h4>定期／不定期更新</h4>
	<p>お知らせやニュース、イベントの告知など。</p>
	</div>
</div>

<div class="update-works right">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_newpg.png') }}" alt=""></div>
	<div class="content">
	<h4>新規ページ追加</h4>
	<p>新しいページの制作。</p>
	</div>
</div>

<div class="update-works-need center">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_need.png') }}" alt=""></div>
	<div class="content">
	<h4>お客様にご用意いただくもの</h4>
	<p>原稿や掲載する写真など。</p>
	</div>
</div>

<div class="link">
	<p><img src="{{ asset('img/hp/hp_icon_arrow.png') }}" alt="" class="icon-arrow"><a href="{{ route('page.show', ['page' => 'hpflow']) }}">ホームページ更新の流れ</a></p>
	<p><img src="{{ asset('img/hp/hp_icon_arrow.png') }}" alt="" class="icon-arrow"><a href="{{ route('page.show', ['page' => 'hpflow2']) }}">更新作業指示方法</a></p>
</div>

<div class="contact">
	<p>その他ご要望がありましたらお気軽にお問い合わせ下さい。</p>
	<p class="sub">ご相談・お見積りは無料です！</p>
	<p><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/hp/hp_btn_contact.png') }}" alt="お問い合わせ・お見積りはこちら"></a></p>
	<p class="tel">TEL 03-3828-7253</p>
</div>


<h2 id="hp" class="both">｜サイトリニューアル</h2>

<div class="wkp">
	<div class="icon"><img src="{{ asset('img/hp/hp_icon_sukkiri.png') }}" alt=""></div>
	<div class="works">
	<p class="bold">ウィズキッドプロジェクトはサイトリニューアルも承っています。小規模のリニューアルからからサイト全体のリニューアルまでお客様のご要望にお応えします。</p>
	</div>
</div>

<div class="point">

	<div class="pink-box">
		<h4>わかりやすい<br>サイト構成</h4>
		<p>トレンドを意識したダイレクトに伝わるサイト構成を目指します。</p>
	</div>
	
	<div class="pink-box">
		<h4>レスポンシブ<br>WEBデザイン</h4>
		<p>PCやタブレット、スマートフォンなど複数のデバイスに対応します。</p>
	</div>
	
	<div class="pink-box last">
		<h4>S N S<br>連 携</h4>
		<p>フェイスブックやツイッターなどSNSと連携します。</p>
	</div>
	
</div>

<div class="contact both">
	<p>その他ご要望がありましたらお気軽にお問い合わせ下さい。</p>
	<p class="sub">ご相談・お見積りは無料です！</p>
	<p><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/hp/hp_btn_contact.png') }}" alt="お問い合わせ・お見積りはこちら"></a></p>
	<p class="tel">TEL 03-3828-7253</p>
</div>

	

</div><!-- end#hp -->
@endsection
