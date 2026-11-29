<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ウィズキッドプロジェクト')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--[if lt IE 9]>
    <script src="https://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
    <script src="{{ asset('js/respond.min.js') }}"></script>
    <![endif]-->
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    @stack('css')

    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('js/pagetop.js') }}"></script>
    <script src="{{ asset('js/post.js') }}"></script>
    @stack('scripts')
</head>
<body>
<div id="container"><!-- 960px -->

<header>
    <div id="site">
        <aside>@hasSection('header_aside')@yield('header_aside')@else{{ request()->routeIs('home') || request()->is('/') ? '名刺印刷・封筒印刷／宅配袋・A4プリンタ帳票カット紙・チェーンストア統一伝票／HP更新' : (request()->route('page') === 'meishi' || request()->is('meishi*') ? '名刺印刷が安い！今なら名刺サンプル作成無料キャンペーン中です！版下制作無料！' : (request()->route('page') === 'lp' || request()->is('lp*') ? 'ウィズキッドプロジェクトの期間限定！名刺サンプル無料作成キャンペーン' : '名刺・封筒印刷／消耗品／ホームページ')) }}@endif</aside>
        <h1><a href="{{ route('home') }}"><img src="{{ asset('img/wkp_logo.png') }}" width="260" height="60" alt="ウィズキッドプロジェクト Whiz Kid Project"></a></h1>
    </div>
    <aside id="header-info">
        <ul>
            <li class="header-email"><a href="{{ route('page.show', ['page' => 'contact']) }}">お問い合わせはこちら <img src="{{ asset('img/icon_email.png') }}" width="24" height="18" alt="お問い合わせはこちら"></a></li>
            <li class="header-home"><a href="{{ route('home') }}"><img src="{{ asset('img/icon_home.png') }}" width="26" height="22" alt="ホーム"></a></li>
        </ul>
        <p class="header-tel both">03-3828-7253</p>
        <p class="header-open">営業時間 9：00〜18：00／定休日：土日祝<br><span>商品は平日のみの出荷です。</span></p>
    </aside><!-- end aside#header-info -->

    <p class="catch both"><a href="{{ route('order') }}" style="color:#FFF">消耗品</a>で経費削減のお手伝い。どこよりも安くお届けします。全国送料無料！
        <span class="pchange"><a href="{{ asset('pdf/price_revision.pdf') }}" target="_blank">価格改定のお願い</a></span></p>

    @php
        $publicHoliday = app(\App\Services\HolidayService::class)->getPublicHoliday();
    @endphp
    @if($publicHoliday)
    <p class="holiday both"><a href="{{ url('/holiday') }}">{{ $publicHoliday->title }} &gt;&gt;</a>　
        @foreach([[$publicHoliday->date_from, $publicHoliday->date_to], [$publicHoliday->date_from_2, $publicHoliday->date_to_2]] as [$from, $to])
            @if($from && $to)
                <span class="cal">{{ app(\App\Services\HolidayService::class)->formatDate($from) }}～{{ app(\App\Services\HolidayService::class)->formatDate($to) }}</span>
            @endif
        @endforeach
    </p>
    @endif
</header><!-- end header -->

@hasSection('cart_layout')
<div id="cart">
    @yield('content')
</div>
@else
<div id="content" class="@yield('content_class', 'information')"><!-- 600px -->
    @yield('content')
</div>

<div id="side"><!-- 300px -->
    @if(request()->route('page') !== 'meishi')
    <p><a href="{{ route('page.show', ['page' => 'payment']) }}"><img src="{{ asset('img/side_fshipping.png') }}" width="300" height="74" alt="全国送料無料"></a></p>
    @endif
    <p><a href="{{ route('home') }}#data-free"><img src="{{ asset('img/side_fdata.png') }}" width="300" height="74" alt="版下データ作成0円"></a></p>
    <p><a href="{{ route('page.show', ['page' => 'lp']) }}"><img src="{{ asset('img/side_fsample.png') }}" width="300" height="74" alt="名刺サンプル作成無料"></a></p>
    <p><a href="{{ route('page.show', ['page' => 'multi']) }}"><img src="{{ asset('img/side_multi.png') }}" width="300" height="74" alt="A4プリンタ帳票 カット紙（マルチタイプ帳票）"></a></p>
    <p><a href="{{ route('page.show', ['page' => 'hp']) }}"><img src="{{ asset('img/side_hp.png') }}" width="300" height="74" alt="ホームページ更新"></a></p>

    <nav id="menu">
        <h3>｜印刷</h3>
        <ul>
            <li><a href="{{ route('page.show', ['page' => 'meishi']) }}"><span class="listmark">&#9654;</span> 名刺印刷</a></li>
            <li><a href="{{ route('page.show', ['page' => 'futou']) }}"><span class="listmark">&#9654;</span> 封筒印刷</a></li>
        </ul>

        <h3>｜消耗品</h3>
        <ul>
            <li><a href="{{ route('order') }}"><span class="listmark">&#9654;</span> 消耗品一覧</a></li>
            <li><a href="{{ route('page.show', ['page' => 'chainstoretoitsu']) }}"><span class="listmark">&#9654;</span> チェーンストア統一伝票</a></li>
            <li><a href="{{ route('page.show', ['page' => 'multi']) }}"><span class="listmark">&#9654;</span> A4プリンタ帳票 カット紙（マルチタイプ帳票）</a></li>
            <li><a href="{{ route('page.show', ['page' => 'takuhai']) }}"><span class="listmark">&#9654;</span> 宅配袋</a></li>
        </ul>

        <h3>｜ホームページ</h3>
        <ul>
            <li><a href="{{ route('page.show', ['page' => 'hp']) }}"><span class="listmark">&#9654;</span> ホームページ更新</a></li>
            <li><a href="{{ route('page.show', ['page' => 'hpflow']) }}"><span class="listmark">&#9654;</span> ホームページ更新の流れ</a></li>
            <li><a href="{{ route('page.show', ['page' => 'hpflow2']) }}"><span class="listmark">&#9654;</span> 更新作業指示方法</a></li>
        </ul>

        <h3>｜インフォメーション</h3>
        <ul>
            <li><a href="{{ route('page.show', ['page' => 'company']) }}"><span class="listmark">&#9654;</span> 会社案内</a></li>
            <li><a href="{{ route('page.show', ['page' => 'payment']) }}"><span class="listmark">&#9654;</span> お支払い方法</a></li>
            <li><a href="{{ route('page.show', ['page' => 'law']) }}"><span class="listmark">&#9654;</span> 法令に基づく表記</a></li>
            <li><a href="{{ route('page.show', ['page' => 'contact']) }}"><span class="listmark">&#9654;</span> お問い合わせ</a></li>
        </ul>
    </nav>
</div><!-- end#side -->
@endif
@if(View::hasSection('payment_info'))
    @yield('payment_info')
@else
    @php
        $currentPage = request()->route('page');
        $pagesWithPayment = ['meishi', 'futou', 'chainstoretoitsu', 'multi', 'takuhai', 'oadenpyo'];
        $showPayment = in_array($currentPage, $pagesWithPayment, true)
            || request()->routeIs('order')
            || request()->is('order*')
            || request()->is('cart*');
    @endphp
    @if($showPayment)
        @include('cart.payment-info')
    @endif
@endif

<footer>
    <ul>
        <li><a href="{{ route('home') }}">ホーム</a>｜</li>
        <li><a href="{{ route('page.show', ['page' => 'company']) }}">会社案内</a>｜</li>
        <li><a href="{{ route('page.show', ['page' => 'payment']) }}">お支払い方法</a>｜</li>
        <li><a href="{{ route('page.show', ['page' => 'law']) }}">法令に基づく表記</a>｜</li>
        <li><a href="{{ route('page.show', ['page' => 'contact']) }}">お問い合わせ</a></li>
    </ul>
    <small>Copyright © {{ date('Y') }} Whiz Kid Project All rights reserved.</small>
</footer><!-- end footer -->

<div id="page-top"><a href="#header">&#9650;</a></div>
</div>

<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-73153100-1', 'auto');
  ga('send', 'pageview');
</script>
</body>
</html>
