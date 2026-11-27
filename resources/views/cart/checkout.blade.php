@extends('layouts.frontend')
@section('title', 'WhizKidProject ご注文フォーム')
@section('cart_layout', '1')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart-checkout.css') }}">
@endpush
@push('scripts')
    <script src="https://ajaxzip3.github.io/ajaxzip3.js" charset="UTF-8"></script>
@endpush
@section('content')
@php
    $customer = $customer ?? [];
    $cart = $cart ?? session('meisai', []);
    $totals = $totals ?? ['meisai_total' => session('meisai_total', 0), 'tax' => session('tax', 0), 'souryo' => session('souryo', 0), 'gokei' => session('gokei', 0)];
    $payment = $payment ?? ['銀行振込' => '銀行振込', '郵便振込' => '郵便振込'];
    $todofuken = $todofuken ?? array_combine($prefectures = explode(' ', '北海道 青森県 岩手県 宮城県 秋田県 山形県 福島県 茨城県 栃木県 群馬県 埼玉県 千葉県 東京都 神奈川県 新潟県 富山県 石川県 福井県 山梨県 長野県 岐阜県 静岡県 愛知県 三重県 滋賀県 京都府 大阪府 兵庫県 奈良県 和歌山県 鳥取県 島根県 岡山県 広島県 山口県 徳島県 香川県 愛媛県 高知県 福岡県 佐賀県 長崎県 熊本県 大分県 宮崎県 鹿児島県 沖縄県'), $prefectures);
@endphp
<h2><img src="{{ asset('img/icon_cart.png') }}" alt="">［ ご注文フォーム ］</h2>
@include('cart.partials.flow', ['step' => 2])
@include('cart.partials.order-list', ['completed' => false])
<form action="{{ route('cart.confirm.prepare') }}" method="post">
    @csrf
    <div id="sign-up"><div id="ctmMst">
        <h3>お客様情報の入力</h3>
        <p>（<span class="hissu">※</span>は必須入力です）</p>
        @if($errors->any())
            <div class="checkout-errors" role="alert"><p>ご入力内容をご確認ください。</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <table><tbody>
            <tr><th class="left"><label for="payment"><span class="hissu">※</span>お支払い方法</label></th><td>
                <select id="payment" name="payment" required><option value="">選択してください</option>@foreach($payment as $value => $label)<option value="{{ $value }}" @selected((string) old('payment', $customer['payment'] ?? '') === (string) $value)>{{ $label }}</option>@endforeach</select>
                <a href="#aboutpay">お支払い方法・送料について詳しくはこちら</a>
            </td></tr>
            @foreach([
                ['company', '御社名', true, 50, '例）有限会社ウィズキッドプロジェクト', 'text'],
                ['busho', '部署名', false, 50, '例）総務部', 'text'],
                ['tanto', 'ご担当者', true, 50, '例）大木久　成造', 'text'],
                ['yubin', '郵便番号', true, 9, '000-0000', 'text'],
            ] as [$name, $label, $required, $maxlength, $placeholder, $type])
                <tr><th class="left"><label for="{{ $name }}">@if($required)<span class="hissu">※</span>@endif{{ $label }}</label></th><td><input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $customer[$name] ?? '') }}" maxlength="{{ $maxlength }}" placeholder="{{ $placeholder }}" @if($required) required @endif>@if($name === 'yubin') <button type="button" onclick="if (window.AjaxZip3) { AjaxZip3.zip2addr('yubin', '', 'todofuken', 'jusho'); } else { alert('住所検索を利用できません。住所を手入力してください。'); }">自動住所入力</button> <span>※入力済みの住所は上書きされます。</span>@endif</td></tr>
            @endforeach
            <tr><th class="left"><span class="hissu">※</span>住所</th><td class="checkout-address">
                <label for="todofuken">都道府県</label><select id="todofuken" name="todofuken" required><option value="">--- 都道府県 ---</option>@foreach($todofuken as $value => $label)<option value="{{ $value }}" @selected((string) old('todofuken', $customer['todofuken'] ?? '') === (string) $value)>{{ $label }}</option>@endforeach</select>
                <label for="jusho">市区町村・番地</label><input id="jusho" name="jusho" value="{{ old('jusho', $customer['jusho'] ?? '') }}" maxlength="100" placeholder="例）文京区根津2-23-5" required>
                <label for="tatemonomei">建物名</label><input id="tatemonomei" name="tatemonomei" value="{{ old('tatemonomei', $customer['tatemonomei'] ?? '') }}" maxlength="50" placeholder="例）○○ビル３Ｆ">
            </td></tr>
            @foreach([
                ['tel', 'お電話番号', 'tel', 20, '例）03-3828-7253'],
                ['fax', 'FAX番号', 'tel', 20, '例）03-3828-7254'],
                ['mail', 'メールアドレス', 'email', 100, '例）info@wkp.co.jp'],
            ] as [$name, $label, $type, $maxlength, $placeholder])
                <tr><th class="left"><label for="{{ $name }}"><span class="hissu">※</span>{{ $label }}</label></th><td><input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $customer[$name] ?? '') }}" maxlength="{{ $maxlength }}" placeholder="{{ $placeholder }}" required></td></tr>
            @endforeach
            <tr><th class="left"><label for="renraku">連絡事項</label></th><td><textarea id="renraku" name="renraku" rows="6" cols="50">{{ old('renraku', $customer['renraku'] ?? '') }}</textarea></td></tr>
        </tbody></table>
    </div></div>
    <p class="note center">個人情報保護法に基づく表示の内容をご確認いただき、ご同意をお願い致します。</p>
    <div id="kojintext">{{ $privacyText }}</div>
    <div class="kojin"><label><input type="checkbox" name="kojin" value="1" class="doui" @checked(old('kojin', $customer['kojin'] ?? false)) required> 同意する</label></div>
    <div class="center"><div class="gray-btn"><a href="{{ route('cart.index') }}">前の画面に戻る</a></div><div class="next-btn"><input type="submit" value="ご注文のご確認"></div></div>
</form>
@endsection