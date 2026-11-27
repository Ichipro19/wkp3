@extends('layouts.frontend')

@section('title', 'お問い合わせ｜ウィズキッドプロジェクト')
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
　<a href="{{ route('home') }}">ホーム</a> ＞ お問い合わせ
</div>

<div id="info"><!-- お問い合わせ -->

<h2 class="both">｜お問い合わせ</h2>

<p class="text">ウィズキッドプロジェクトをご利用いただきましてありがとうございます。<br class="none">お急ぎの場合は、お電話でお問い合わせ下さい。</p>

<h3 class="subtitle">お電話でのお問い合わせ</h3>
<hr class="subtitle">

<p class="contact"><img src="{{ asset('img/icon_blue_tel.png') }}" alt="" class="icon">03-3828-7253</p>
<p class="text">受付時間：平日9：00〜18：00（祝日・年末年始除く）</p>

<h3 class="subtitle">FAXでのお問い合わせ</h3>
<hr class="subtitle">

<p class="contact"><img src="{{ asset('img/icon_blue_fax.png') }}" alt="" class="icon">03-3828-7254</p>

<h3 class="subtitle">メールでのお問い合わせ</h3>
<hr class="subtitle">

<p class="contact"><img src="{{ asset('img/icon_blue_mail.png') }}" alt="" class="icon"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ">info@wkp.co.jp</a></p>



</div><!-- end#hpflow -->
@endsection
