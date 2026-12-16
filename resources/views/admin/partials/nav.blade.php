<header class="admin-header">
    <div class="admin-brand"><img src="{{ asset('img/admin-logo.gif') }}" alt="WKP System Manager"></div>
    <nav class="admin-nav" aria-label="管理メニュー">
        <a @class(['active' => $active === 'orders']) href="{{ route('admin.orders.index') }}" @if($active === 'orders') aria-current="page" @endif>注文管理</a>
        <a @class(['active' => $active === 'holidays']) href="{{ route('admin.holidays.index') }}" @if($active === 'holidays') aria-current="page" @endif>休日管理</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">公開サイト</a>
        <form method="post" action="{{ route('logout') }}">@csrf <button type="submit">ログアウト</button></form>
    </nav>
</header>
