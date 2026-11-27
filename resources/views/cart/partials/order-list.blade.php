<div id="d_cart"><div id="order-list">
    @if(!empty($cart))
        <h3>{{ $completed ? 'ご注文内容（確定）' : 'ご注文の商品' }}</h3>
        <table>
            <thead><tr><th colspan="2">商　　品</th><th class="right">単価</th><th class="right">数量</th><th class="right">小計</th><th></th></tr></thead>
            <tbody>
            @foreach($cart as $item)
                <tr>
                    <td class="col_1 center">
                        @if(!empty($item['image']))
                            <img src="{{ asset($item['image']) }}" width="50" class="vm" alt="">
                        @else
                            <div class="shohinimg">{{ $item['shohin_id'] }}</div>
                        @endif
                    </td>
                    <td class="col_2">{{ $item['shohin_name'] }}</td>
                    <td class="col_3 right">￥{{ number_format($item['tanka']) }}</td>
                    <td class="col_4 right">{{ $item['suryo'] }}</td>
                    <td class="col_5 right">￥{{ number_format($item['syokei']) }}</td>
                    <td class="col_6"></td>
                </tr>
            @endforeach
            </tbody>
            <tfoot id="total_area">
                @foreach(['meisai_total' => '小計', 'tax' => '税金', 'souryo' => '送料', 'gokei' => '合計'] as $key => $label)
                    <tr @if($loop->first) class="kei1" @endif><td colspan="4" @if($loop->last) class="kei" @endif>{{ $label }}</td><td @if($loop->last) class="kei" @endif>￥{{ number_format($totals[$key]) }}</td><td @if($loop->last) class="kei" @endif></td></tr>
                @endforeach
            </tfoot>
        </table>
    @else
        <p class="center">商品明細はありません。</p>
    @endif
</div></div>