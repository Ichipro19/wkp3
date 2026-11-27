@extends('layouts.frontend')
@section('title', 'WhizKidProject ご注文完了')
@section('cart_layout', '1')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart-checkout.css') }}">
@endpush
@section('content')
@php
    $cart = $cart ?? [];
    $totals = $totals ?? ['meisai_total' => 0, 'tax' => 0, 'souryo' => 0, 'gokei' => 0];
@endphp
<h2><img src="{{ asset('img/icon_cart.png') }}" alt="">［ ご注文完了 ］</h2>
@include('cart.partials.flow', ['step' => 4])
@if(!empty($salno))
<div class="center checkout-complete">
    <h3>ご注文ありがとうございました！</h3>
    <p>ご注文番号： <strong>{{ $salno }}</strong></p>
    <p>ご注文の確認メールを送信しましたのでご確認下さい。</p>
</div>
@include('cart.partials.order-list', ['completed' => true])
@else
<p class="checkout-errors" role="alert">注文完了情報を確認できません。</p>
@endif
<div class="center"><div class="gray-btn"><a href="{{ route('home') }}">トップページへ</a></div></div>
@endsection