@extends('layouts.frontend')
@section('title', 'WhizKidProject ご注文の確認')
@section('cart_layout', '1')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart-checkout.css') }}">
@endpush
@section('content')
@php
    $customer = $customer ?? [];
    $cart = $cart ?? session('meisai', []);
    $totals = $totals ?? ['meisai_total' => session('meisai_total', 0), 'tax' => session('tax', 0), 'souryo' => session('souryo', 0), 'gokei' => session('gokei', 0)];
@endphp
<h2><img src="{{ asset('img/icon_cart.png') }}" alt="">［ ご注文の確認 ］</h2>
@include('cart.partials.flow', ['step' => 3])
@include('cart.partials.order-list', ['completed' => false])
<div id="sign-up"><div id="ctmMst">
    <h3>お客様情報</h3>
    <table><tbody>
        @foreach(['payment' => 'お支払い方法', 'company' => '御社名', 'busho' => '部署名', 'tanto' => 'ご担当者', 'yubin' => '郵便番号', 'address' => '住所', 'tel' => 'お電話番号', 'fax' => 'FAX番号', 'mail' => 'メールアドレス', 'renraku' => '連絡事項'] as $key => $label)
            <tr><th class="left">{{ $label }}</th><td class="checkout-value">@if($key === 'address'){{ $customer['todofuken'] ?? '' }} {{ $customer['jusho'] ?? '' }} {{ $customer['tatemonomei'] ?? '' }}@elseif($key === 'payment'){{ ($payment ?? [])[$customer['payment'] ?? ''] ?? ($customer['payment'] ?? '') }}@else{{ $customer[$key] ?? '' }}@if($key === 'tanto' && !empty($customer[$key])) 様 @endif @endif</td></tr>
        @endforeach
    </tbody></table>
</div></div>
<form action="{{ route('cart.store') }}" method="post">
    @csrf
    <div class="center"><div class="gray-btn"><a href="{{ route('cart.checkout') }}">前の画面に戻る</a></div><div class="next-btn"><input type="submit" value="ご注文を確定する"></div></div>
</form>
@endsection