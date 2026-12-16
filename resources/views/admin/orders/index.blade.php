<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>注文管理</title>
    <link rel="stylesheet" href="{{ asset('css/admin-holidays.css') }}">
</head>
<body>
@include('admin.partials.nav', ['active' => 'orders'])
<main class="admin-main">
    <h1>注文管理</h1>
    @if($errors->any())<div class="errors" role="alert"><strong>入力内容をご確認ください。</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="get" action="{{ route('admin.orders.index') }}" class="order-search">
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
        <table class="settings">
            <tr><th><label for="date_from">注文日</label></th><td>
                <div class="period">
                    <input type="date" id="date_from" name="date_from" aria-label="注文日（開始）" value="{{ $filters['date_from'] ?? '' }}">
                    <span>～</span>
                    <input type="date" id="date_to" name="date_to" aria-label="注文日（終了）" value="{{ $filters['date_to'] ?? '' }}">
                    @php
                        $todayStr = now()->format('Y-m-d');
                        $isToday = !empty($filters['today']) || (!empty($filters['date_from']) && !empty($filters['date_to']) && $filters['date_from'] === $todayStr && $filters['date_to'] === $todayStr);
                    @endphp
                    <label class="today-checkbox">
                        <input type="checkbox" id="today_only" name="today" value="1" @checked($isToday)>
                        本日の注文
                    </label>
                </div>
            </td>
            <th><label for="company">会社名</label></th><td><input class="wide" id="company" name="company" maxlength="100" value="{{ $filters['company'] ?? '' }}"></td></tr>
            <tr><th><label for="tanto">担当者名</label></th><td><input class="wide" id="tanto" name="tanto" maxlength="100" value="{{ $filters['tanto'] ?? '' }}"></td>
            <th><label for="tel">TEL</label></th><td><input class="wide" id="tel" name="tel" maxlength="30" value="{{ $filters['tel'] ?? '' }}"></td></tr>
            <tr><th><label for="mail">メールアドレス</label></th><td><input class="wide" id="mail" name="mail" maxlength="100" value="{{ $filters['mail'] ?? '' }}"></td>
            <th><label for="payment">支払方法</label></th><td>
                <select id="payment" name="payment">
                    <option value="">指定なし</option>
                    @foreach($payments as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['payment'] ?? '') === (string) $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </td></tr>
            <tr><th><label for="shohin_name">商品名</label></th><td colspan="3"><input class="wide" id="shohin_name" name="shohin_name" maxlength="100" value="{{ $filters['shohin_name'] ?? '' }}"></td></tr>
        </table>
        <div class="actions">
            <button type="submit" name="export" value="csv" formaction="{{ route('admin.orders.export') }}" class="button-link button-csv">CSV書き出し</button>
            <a class="button-link button-clear" href="{{ route('admin.orders.index') }}">条件クリア</a>
            <button type="submit" class="primary button-search">検索</button>
        </div>
    </form>

    <p>{{ number_format($orders->total()) }} 件</p>
    <table class="order-list">
        <thead><tr>
            @foreach(['ordered_at' => '注文日', 'sal_no' => '注文番号', 'company' => '会社名', 'tanto' => '担当者名', 'tel' => 'TEL', 'mail' => 'メールアドレス', 'payment' => '支払方法', 'items' => '注文内容', 'total' => '合計'] as $column => $label)
                @if($column === 'items')
                    <th>{{ $label }}</th>
                @else
                    @php $current = $sort === $column; $nextDir = $current ? ($dir === 'asc' ? 'desc' : 'asc') : ($column === 'ordered_at' || $column === 'total' ? 'desc' : 'asc'); @endphp
                    <th @if($current) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif>
                        <a class="sort-link @if($current) current @endif" href="{{ route('admin.orders.index', array_merge(request()->except(['page', 'sort', 'dir']), ['sort' => $column, 'dir' => $nextDir])) }}" title="{{ $label }}で{{ $nextDir === 'asc' ? '昇順' : '降順' }}に並べ替え">{{ $label }}@if($current) <span aria-hidden="true">{{ $dir === 'asc' ? '▲' : '▼' }}</span>@endif</a>
                    </th>
                @endif
            @endforeach
        </tr></thead>
        <tbody>
        @forelse($orders as $order)
            @php $orderItems = $items[$order->sal_no.'|'.$order->customer_id] ?? collect(); @endphp
            <tr>
                <td>{{ $order->ordered_at ? substr((string) $order->ordered_at, 0, 10) : '' }}</td>
                <td>{{ $order->sal_no }}</td>
                <td>{{ $order->company }}</td>
                <td>{{ trim(($order->busho ? $order->busho.' ' : '').$order->tanto) }}</td>
                <td>{{ $order->tel }}</td>
                <td>@if($order->mail)<a href="{{ \App\Http\Controllers\AdminOrderController::shippingMailto($order, $orderItems) }}" title="発送メールを作成">{{ $order->mail }}</a>@endif</td>
                <td>{{ $payments[$order->payment] ?? '' }}</td>
                <td class="items"><ul>@foreach($orderItems as $item)<li>{{ $item->shohin_name }} × {{ number_format($item->suryo) }}</li>@endforeach</ul></td>
                <td class="num">￥{{ number_format((int) $order->total) }}</td>
            </tr>
        @empty
            <tr><td colspan="9">該当する注文はありません。</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pager">{{ $orders->links('admin.partials.pagination') }}</div>
</main>
<footer class="admin-footer">Whiz Kid Project System Manager</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var todayCheckbox = document.getElementById('today_only');
    var dateFrom = document.getElementById('date_from');
    var dateTo = document.getElementById('date_to');
    if (!todayCheckbox || !dateFrom || !dateTo) return;

    var todayStr = '{{ now()->format('Y-m-d') }}';
    var defaultFromStr = '{{ now()->subMonth()->format('Y-m-d') }}';
    var defaultToStr = '{{ now()->addMonth()->format('Y-m-d') }}';

    todayCheckbox.addEventListener('change', function () {
        if (this.checked) {
            dateFrom.dataset.prev = dateFrom.value;
            dateTo.dataset.prev = dateTo.value;
            dateFrom.value = todayStr;
            dateTo.value = todayStr;
        } else {
            dateFrom.value = (dateFrom.dataset.prev !== undefined && dateFrom.dataset.prev !== todayStr) ? dateFrom.dataset.prev : defaultFromStr;
            dateTo.value = (dateTo.dataset.prev !== undefined && dateTo.dataset.prev !== todayStr) ? dateTo.dataset.prev : defaultToStr;
        }
    });

    function syncTodayCheckbox() {
        todayCheckbox.checked = (dateFrom.value === todayStr && dateTo.value === todayStr);
    }

    dateFrom.addEventListener('input', syncTodayCheckbox);
    dateTo.addEventListener('input', syncTodayCheckbox);
    dateFrom.addEventListener('change', syncTodayCheckbox);
    dateTo.addEventListener('change', syncTodayCheckbox);
});
</script>
</body>
</html>
