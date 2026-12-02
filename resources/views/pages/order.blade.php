@extends('layouts.frontend')

@section('title', '消耗品一覧｜ウィズキッドプロジェクト')
@section('content_class', 'supplies')
@section('cart_layout', '1')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')
<div id="d_cart">
    <h2><img src="{{ asset('img/icon_oalist.gif') }}" alt="安いOAサプライ">［ 消耗品一覧 ］</h2>
    <div id="shohin-list">
        <form id="fm" name="fm" action="{{ route('cart.addall') }}" method="POST">
            @csrf

            {{-- 1. チェーンストア統一伝票 (Category 2) --}}
            <h3 class="oa-supply">｜チェーンストア統一伝票</h3>
            <table>
                <tr>
                    <th style="width:100px"></th>
                    <th style="width:220px">商品名</th>
                    <th>仕様</th>
                    <th style="width:120px">単価</th>
                    <th style="width:70px">数量</th>
                </tr>
                @if(isset($shohin[2]))
                    @foreach($shohin[2] as $dat)
                    <tr>
                        <td class="simg">
                            @if(!empty($dat->image_url))
                                <img src="{{ asset($dat->image_url) }}" width="50" class="vm" alt="{{ $dat->name }}">
                            @endif
                            <input type="hidden" name="shohin_id_{{ $dat->id }}" value="{{ $dat->id }}">
                        </td>
                        <td class="sname aka">{!! nl2br(e($dat->name)) !!}</td>
                        <td class="siyo">{!! nl2br(e($dat->siyo)) !!}</td>
                        <td class="right siyo">
                            <span class="tanka">￥{{ number_format($dat->tanka) }}</span><br>
                            {{ $dat->suryo_biko }}
                        </td>
                        <td class="center suryo">
                            <select name="suryo_{{ $dat->id }}">
                                <option value="">0</option>
                                @for($i = 1; $i <= ($dat->max_suryo ?? 10); $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select> {{ $dat->tani }}
                        </td>
                    </tr>
                    @endforeach
                @endif
            </table>

            {{-- 2. A4プリンタ帳票 カット紙（マルチタイプ帳票） (Category 3) --}}
            <h3 class="oa-supply">｜A4プリンタ帳票 カット紙（マルチタイプ帳票）</h3>
            <table>
                <tr>
                    <th style="width:100px"></th>
                    <th style="width:220px">商品名</th>
                    <th>仕様</th>
                    <th style="width:120px">単価</th>
                    <th style="width:70px">数量</th>
                </tr>
                @if(isset($shohin[3]))
                    @foreach($shohin[3] as $dat)
                    <tr>
                        <td class="simg">
                            @if(!empty($dat->image_url))
                                <img src="{{ asset($dat->image_url) }}" width="50" class="vm" alt="{{ $dat->name }}">
                            @endif
                            <input type="hidden" name="shohin_id_{{ $dat->id }}" value="{{ $dat->id }}">
                        </td>
                        <td class="sname aka">{!! nl2br(e($dat->name)) !!}</td>
                        <td class="siyo">{!! nl2br(e($dat->siyo)) !!}</td>
                        <td class="right siyo">
                            <span class="tanka">￥{{ number_format($dat->tanka) }}</span><br>
                            {{ $dat->suryo_biko }}
                        </td>
                        <td class="center suryo">
                            <select name="suryo_{{ $dat->id }}">
                                <option value="">0</option>
                                @for($i = 1; $i <= ($dat->max_suryo ?? 10); $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select> {{ $dat->tani }}
                        </td>
                    </tr>
                    @endforeach
                @endif
            </table>

            {{-- 3. 宅配袋 (Category 1) --}}
            <h3 class="oa-supply">｜宅配袋</h3>
            <div id="takuhai" class="attention">
                <img src="{{ asset('img/takuhai/icon_caution.png') }}" style="width:32px" alt="注意">
                <p>宅配袋のご注文は<span class="org">２包み</span>からとなります。組み合わせは<span class="org">自由</span>です。
                <span class="small smpbr">例）PETフィルムLサイズ1包み+白無地Sサイズ1包み</span></p>
            </div>
            <table>
                <tr>
                    <th style="width:100px"></th>
                    <th style="width:220px">商品名</th>
                    <th>仕様</th>
                    <th style="width:120px">単価</th>
                    <th style="width:70px">数量</th>
                </tr>
                @if(isset($shohin[1]))
                    @foreach($shohin[1] as $dat)
                    <tr>
                        <td class="simg">
                            @if(!empty($dat->image_url))
                                <img src="{{ asset($dat->image_url) }}" width="50" class="vm" alt="{{ $dat->name }}">
                            @endif
                            <input type="hidden" name="shohin_id_{{ $dat->id }}" value="{{ $dat->id }}">
                        </td>
                        <td class="sname aka">{!! nl2br(e($dat->name)) !!}</td>
                        <td class="siyo">{!! nl2br(e($dat->siyo)) !!}</td>
                        <td class="right siyo">
                            <span class="tanka">￥{{ number_format($dat->tanka) }}</span><br>
                            {{ $dat->suryo_biko }}
                        </td>
                        <td class="center suryo">
                            <select name="suryo_{{ $dat->id }}">
                                <option value="">0</option>
                                @for($i = 1; $i <= ($dat->max_suryo ?? 20); $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select> {{ $dat->tani }}
                        </td>
                    </tr>
                    @endforeach
                @endif
            </table>

            <div class="center" style="margin-top:20px;text-align:center;">
                <div class="gray-btn">
                    <a href="{{ route('home') }}">ホームに戻る</a>
                </div>
                <div class="next-btn center" style="vertical-align:top;">
                    <div class="submit"><input type="submit" value="買い物カゴに追加"></div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
