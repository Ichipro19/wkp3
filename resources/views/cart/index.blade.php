@extends('layouts.frontend')

@section('title', 'WhizKidProject 買い物かご')
@section('content_class', 'information')
@section('cart_layout', '1')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')
<h2><img src="{{ asset('img/icon_cart.png') }}" alt="カート">［ 買い物カゴ ］</h2>
<div id="flow">
    <ul>
        <li class="active">1. 買い物カゴの確認</li>
        <li class="arrow"><img src="{{ asset('img/arrow.png') }}" style="width:10px" alt=">"></li>
        <li>2. ご注文フォーム</li>
        <li class="arrow"><img src="{{ asset('img/arrow_d.png') }}" alt=">"></li>
        <li>3. ご注文の確認</li>
        <li class="arrow"><img src="{{ asset('img/arrow_d.png') }}" alt=">"></li>
        <li>4. ご注文完了</li>
    </ul>
</div>

<div id="d_cart">
    <div id="order-list">
        @if(!$checkTakuhai)
            <div class="attention" style="margin-bottom:15px;background:#fff3cd;border:1px solid #ffeeba;padding:10px;color:#856404;">
                <p>宅配袋のご注文は２包からとなります。組み合わせは自由です。<br>例）PETフィルムLサイズ1包み+白無地Sサイズ1包み</p>
            </div>
        @endif

        @if(!empty($cart) && count($cart) > 0)
            <table>
                <thead>
                    <tr>
                        <th colspan="2">商　　品</th>
                        <th style="text-align:right">単価</th>
                        <th style="text-align:right">数量</th>
                        <th style="text-align:right">小計</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $item)
                    <tr>
                        <td class="col_1 center" style="width:60px;">
                            @if(!empty($item['image']))
                                <img src="{{ asset($item['image']) }}" width="50" class="vm" alt="{{ $item['shohin_name'] }}">
                            @else
                                <div class="shohinimg">{{ $item['shohin_id'] }}</div>
                            @endif
                        </td>
                        <td class="col_2">{{ $item['shohin_name'] }}</td>
                        <td class="col_3 right">￥{{ number_format($item['tanka']) }}</td>
                        <td class="col_4 right">
                            <form action="{{ route('cart.update', ['id' => $item['shohin_id']]) }}" method="POST" style="display:inline;">
                                @csrf
                                <select name="quantity" onchange="this.form.submit()">
                                    @for($i = 1; $i <= 20; $i++)
                                        <option value="{{ $i }}" {{ $item['suryo'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </form>
                        </td>
                        <td class="col_5 right">￥{{ number_format($item['syokei']) }}</td>
                        <td class="col_6 center">
                            <a href="{{ route('cart.remove', ['id' => $item['shohin_id']]) }}">削除</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot id="total_area">
                    <tr class="kei1">
                        <td colspan="4">小計</td>
                        <td>￥{{ number_format(Session::get('meisai_total', 0)) }}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="4">消費税</td>
                        <td>￥{{ number_format(Session::get('tax', 0)) }}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="4">送料</td>
                        <td>￥{{ number_format(Session::get('souryo', 0)) }}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="kei" colspan="4">合計</td>
                        <td class="kei">￥{{ number_format(Session::get('gokei', 0)) }}</td>
                        <td class="kei"></td>
                    </tr>
                </tfoot>
            </table>

            <div class="center" style="margin-top:20px;text-align:center;">
                上記の内容でよろしければ、<span class="smpbr">ご注文フォームへお進みください。</span>
            </div>

            <div class="center" style="margin-top:20px;text-align:center;">
                <div class="gray-btn">
                    <a href="{{ route('home') }}">お買い物を続ける</a>
                </div>
                <div class="next-btn">
                    <a href="{{ route('cart.checkout') }}">ご注文フォーム</a>
                </div>
            </div>
        @else
            <div style="padding:40px 20px;text-align:center;">
                <p>現在、買い物カゴに商品はございません。</p>
                <div class="gray-btn" style="margin-top:20px;display:inline-block;">
                    <a href="{{ route('home') }}">トップページに戻る</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
