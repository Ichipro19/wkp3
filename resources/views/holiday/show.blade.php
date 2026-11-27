@extends('layouts.frontend')

@section('title', $holiday->title)

@push('css')
<link rel="stylesheet" href="{{ asset('css/info2.css') }}">
<style>
    #info-closed .calendar { max-width: 100%; }
    #info-closed .calendar table { width: 100%; border-collapse: collapse; }
</style>
@endpush

@section('content')
<div id="bread"><a href="{{ route('home') }}">ホーム</a> ＞ 休業日のご案内</div>
<div id="info-closed">
    <h2 class="both">｜{{ $holiday->title }}</h2>
    <div class="text">{!! \App\Services\HolidayRichText::render($holiday->comment) !!}</div>
    @if($calendar)
        <h3 class="subtitle">営業日カレンダー</h3>
        <hr class="subtitle">
        <div class="calendar">
            @foreach($calendar as $month)
                <table>
                    <caption>＜{{ $month['label'] }}＞</caption>
                    <thead><tr>@foreach(['日', '月', '火', '水', '木', '金', '土'] as $weekday)<th scope="col">{{ $weekday }}</th>@endforeach</tr></thead>
                    <tbody>
                    @foreach($month['weeks'] as $week)
                        <tr>@foreach($week as $day)<td class="{{ $day['class'] ?? 'blank' }}">{{ $day['day'] ?? '' }}</td>@endforeach</tr>
                    @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>
    @endif
    <div class="wkp-closed">
    <h4><span class="red">■</span> {{ $holidayService->getHolidayCodes()[$holiday->holiday_code] ?? '休業日' }}</h4>
    @foreach([[$holiday->date_from, $holiday->date_to], [$holiday->date_from_2, $holiday->date_to_2]] as [$from, $to])
        @if($from && $to)
            <p class="red">{{ $holidayService->formatDate($from) }}～{{ $holidayService->formatDate($to) }}</p>
        @endif
    @endforeach
    @if($holiday->nohin_to)
        <p>業務開始：{{ $holidayService->formatDate($holiday->nohin_to) }}より</p>
    @endif
    </div>
    <div class="attention both">
        <h4>ご注意下さい！</h4>
        <p>お届けする商品や地域によっては、通常納期より日数が掛かる場合があります。<br>余裕を持ったご発注をお願いいたします。</p>
    </div>
    <h3 class="subtitle">納品日・お届け予定一覧</h3>
    <hr class="subtitle">
    <p class="text">配送につきましては必ず下記「納品日・お届け予定一覧」をご確認の上、ご注文いただけますようお願いいたします。@if($holiday->nohin_to) また、休業中にいただきましたお問い合わせは、{{ $holidayService->formatDate($holiday->nohin_to) }}以降のご返答となります。@endif</p>
    <div class="nav"><h4>商品により納品日・お届け予定が異なりますのでご確認下さい。</h4><ul>
        @foreach($categories as $id => $name)
            <li><a href="#ctg_{{ $id }}"><span class="listmark">▶</span> {{ [2 => 'チェーンストア統一伝票', 3 => 'A4プリンタ帳票 カット紙（マルチタイプ帳票）', 4 => '名刺印刷', 5 => '封筒印刷'][$id] ?? $name }}</a></li>
        @endforeach
    </ul></div>
    <p class="note small">※一部の地域に関しましては下記の表に該当しない場合もございます。予めご了承ください。</p>
    @foreach($categories as $id => $name)
        <div class="sch" id="ctg_{{ $id }}">
            <h4>{{ [2 => 'チェーンストア統一伝票', 3 => 'A4プリンタ帳票 カット紙（マルチタイプ帳票）', 4 => '名刺印刷', 5 => '封筒印刷'][$id] ?? $name }}</h4>
            @if($id == 5)
                <table class="sch-table">
                    <tr><th>納品日</th><th>受注／受付</th><th>お届け予定日</th></tr>
                    <tr class="bg"><td>{{ isset($details['dates'][1][0]) ? $holidayService->formatDate($details['dates'][1][0]->hasso_date).' ～' : '' }}</td><td class="red" colspan="2">納期は別途お問い合わせ下さい。</td></tr>
                </table>
            @else
                <table class="sch-table">
                    <tr><th>納品日</th><th>受注／受付</th><th>お届け予定日</th></tr>
                    @forelse($details['dates'][$id] ?? [] as $date)
                        <tr class="{{ $loop->odd ? 'bg' : '' }} {{ $date->order_flg ? '' : 'closed' }}">
                            <td>{{ $holidayService->formatDate($date->hasso_date) }}</td>
                            <td>{{ $date->order_flg ? '○' : '×' }}</td>
                            <td>{{ $date->yotei_date }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">日程はお問い合わせください。</td></tr>
                    @endforelse
                </table>
            @endif
            @foreach($details['comments'][$id] ?? [] as $comment)
                <div class="add">{!! nl2br(e($comment->comment)) !!}</div>
            @endforeach
        </div>
    @endforeach
    <div class="contact">
        <p class="mailtel"><a href="mailto:info@wkp.co.jp?subject=お問い合わせ"><img src="{{ asset('img/btn_toiawase_b.png') }}" width="160" height="33" alt="お問い合わせはこちら"></a><br><span class="bold">TEL 03-3828-7253</span></p>
        <p>ご不明な点はお気軽にお問い合わせください。<br>営業担当が対応させていただきます。</p>
    </div>
</div>
@endsection