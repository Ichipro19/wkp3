<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>休日管理</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css">
    <link rel="stylesheet" href="{{ asset('css/admin-holidays.css') }}">
</head>
<body>
<header class="admin-header">
    <div class="admin-brand"><img src="{{ asset('img/admin-logo.gif') }}" alt="WKP System Manager"></div>
    <nav class="admin-nav" aria-label="管理メニュー">
        <a class="active" href="{{ route('admin.holidays.index') }}" aria-current="page">休日管理</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">公開サイト</a>
        <form method="post" action="{{ route('logout') }}">@csrf <button type="submit">ログアウト</button></form>
    </nav>
</header>
<main class="admin-main">
    <h1>休日管理</h1>
    @if(session('status'))<p class="message" role="status">{{ session('status') }}</p>@endif
    @if($errors->any())<div class="errors" role="alert"><strong>入力内容をご確認ください。</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="selection">
        <form method="get" action="{{ route('admin.holidays.index') }}">
            <label for="holiday-selection"><strong>登録済みの休業設定：</strong></label>
            <select id="holiday-selection" name="id">
                <option value="">新規登録</option>
                @foreach($holidays as $item)
                    <option value="{{ $item->id }}" @selected($holiday && $holiday->id == $item->id)>{{ $item->title }}（{{ $item->active ? '公開' : '非公開' }}）</option>
                @endforeach
            </select>
            <button type="submit">表示</button>
        </form>
    </div>

    <form id="holiday-form" method="post" action="{{ $holiday ? route('admin.holidays.update', $holiday->id) : route('admin.holidays.store') }}">
        @csrf
        @if($holiday) @method('PUT') @endif
        <table class="settings">
            <tr><th class="required"><label for="holiday_code">休日種別</label></th><td>
                <select id="holiday_code" name="holiday_code" required>
                    @foreach(\App\Services\HolidayAdminService::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(old('holiday_code', $holiday->holiday_code ?? 1) == $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="button" id="set-defaults">種別の初期日付を設定</button>
                <p class="hint">初期日付は旧版の固定日付を基にした目安です。実際の休業日を確認してください。</p>
            </td></tr>
            <tr><th class="required"><label for="title">タイトル</label></th><td><input class="wide" id="title" name="title" maxlength="50" required value="{{ old('title', $holiday->title ?? '') }}"></td></tr>
            <tr><th>公開</th><td><input type="hidden" name="active" value="0"><label><input type="checkbox" name="active" value="1" @checked(old('active', $holiday->active ?? 0))> 公開する</label></td></tr>
            <tr><th><label for="comment">休業案内</label></th><td>
                <textarea id="comment" name="comment">{{ old('comment', $holiday->comment ?? '') }}</textarea>
                <div id="rich-text-controls" hidden>
                    <div id="comment-editor">{!! \App\Services\HolidayRichText::render(old('comment', $holiday->comment ?? '')) !!}</div>
                </div>
            </td></tr>
            @foreach(['公開期間' => ['post_start', 'post_end'], '休業期間' => ['date_from', 'date_to'], '休業期間（追加）' => ['date_from_2', 'date_to_2'], '納品期間' => ['nohin_from', 'nohin_to']] as $label => $names)
                <tr><th @if(in_array($names[0], ['date_from', 'nohin_from'])) class="required" @endif>{{ $label }}</th><td>
                    <div class="period">
                        @foreach($names as $name)
                            @if(!$loop->first)<span>～</span>@endif
                            <input aria-label="{{ $label }}{{ $loop->first ? '開始' : '終了' }}" type="{{ str_starts_with($name, 'post_') ? 'datetime-local' : 'date' }}" name="{{ $name }}" value="{{ old($name, isset($holiday->$name) ? (str_starts_with($name, 'post_') ? \Carbon\Carbon::parse($holiday->$name)->format('Y-m-d\TH:i') : substr($holiday->$name, 0, 10)) : '') }}" @if(in_array($name, ['date_from', 'date_to', 'nohin_from', 'nohin_to'])) required @endif>
                        @endforeach
                    </div>
                    @if($names[0] === 'nohin_from')<p class="hint">※納品期間分の納品データを商品別に作成します。</p>@endif
                </td></tr>
            @endforeach
        </table>
        <div class="actions">
            <button type="submit" class="primary">{{ $holiday ? '休業設定を更新' : '登録' }}</button>
            <button type="submit" name="generate" value="1" onclick="return confirm('保存して日程を自動作成します。既存の日程は上書きされます。よろしいですか？')">保存して日程を自動作成</button>
            @if($holiday)<button type="submit" form="delete-holiday">休業設定を削除</button>@endif
        </div>

        <p class="preview-note">以下の商品別日程・コメントは、上の「{{ $holiday ? '休業設定を更新' : '登録' }}」で保存されます。<br>自動作成すると既存の日程は上書きされます。</p>
        <div class="preview-wrap"><div class="preview">
            <h2>{{ old('title', $holiday->title ?? '') ?: '休業日のご案内' }}</h2>
            <h3>納品日・お届け予定一覧</h3>
            <p>商品により納品日・お届け予定が異なります。</p>
            <nav class="category-nav" aria-label="商品別日程">
                @foreach(\App\Services\HolidayAdminService::CATEGORIES as $category => $label)<a href="#category-{{ $category }}">▶ {{ $label }}</a>@endforeach
            </nav>
            @foreach(\App\Services\HolidayAdminService::CATEGORIES as $category => $label)
                <section class="schedule" id="category-{{ $category }}">
                    <h4>{{ $label }}</h4>
                    <table>
                        <thead><tr><th>納品日</th><th>受注／受付</th><th>お届け予定日</th></tr></thead>
                        <tbody>
                        @forelse($dates[$category] ?? [] as $date)
                            <tr><td>{{ substr($date->hasso_date, 0, 10) }}</td><td>
                                <input type="hidden" name="dates[{{ $date->id }}][order_flg]" value="0">
                                <label><input type="checkbox" name="dates[{{ $date->id }}][order_flg]" value="1" @checked(old('dates.'.$date->id.'.order_flg', $date->order_flg))> 受付</label>
                            </td><td><input type="text" aria-label="{{ $label }} {{ substr($date->hasso_date, 0, 10) }} お届け予定日" name="dates[{{ $date->id }}][yotei_date]" maxlength="30" value="{{ old('dates.'.$date->id.'.yotei_date', $date->yotei_date) }}"></td></tr>
                        @empty
                            <tr><td colspan="3">{{ $category === 5 ? '納期は別途お問い合わせください。' : '日程は未作成です。「自動作成」で作成してください。' }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                    <label class="comment">コメント<textarea name="comments[{{ $category }}]">{{ old('comments.'.$category, $comments[$category] ?? '') }}</textarea></label>
                </section>
            @endforeach
        </div></div>
        <div class="actions"><button type="submit" class="primary">{{ $holiday ? '休業設定を更新' : '登録' }}</button></div>
    </form>
    @if($holiday)<form id="delete-holiday" method="post" action="{{ route('admin.holidays.destroy', $holiday->id) }}" onsubmit="return confirm('選択された休業設定と日程・コメントをすべて削除します。よろしいですか？')">@csrf @method('DELETE')</form>@endif
</main>
<footer class="admin-footer">Whiz Kid Project System Manager</footer>
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script>
    (() => {
        const form = document.getElementById('holiday-form');
        const selection = document.getElementById('holiday-selection');
        selection.addEventListener('change', () => selection.form.requestSubmit());
        const textarea = document.getElementById('comment');
        const controls = document.getElementById('rich-text-controls');
        if (window.Quill) {
            const editor = new Quill('#comment-editor', {
                theme: 'snow',
                modules: { toolbar: [['bold', 'italic', 'underline'], [{ color: [] }, { background: [] }], [{ list: 'ordered' }, { list: 'bullet' }], ['clean']] },
                formats: ['bold', 'italic', 'underline', 'color', 'background', 'list']
            });
            editor.root.setAttribute('aria-label', '休業案内');
            controls.hidden = false;
            textarea.hidden = true;
            form.addEventListener('submit', () => { textarea.value = editor.root.innerHTML; });
        }
        const defaults = {1: ['04-29', '05-05'], 2: ['08-11', '08-15'], 3: ['09-16', '09-23'], 4: ['12-29', '01-03']};
        const format = date => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const offset = (date, days) => { const result = new Date(date); result.setDate(result.getDate() + days); return format(result); };
        document.getElementById('set-defaults').addEventListener('click', () => {
            const names = ['post_start', 'post_end', 'date_from', 'date_to', 'nohin_from', 'nohin_to'];
            if (names.some(name => form.elements[name].value) && !confirm('入力済みの公開・休業・納品期間を初期日付で上書きしますか？')) return;
            const code = form.elements.holiday_code.value;
            const year = new Date().getFullYear();
            const [startMonth, endMonth] = defaults[code];
            const start = new Date(`${year}-${startMonth}T00:00:00`);
            const end = new Date(`${year + (code === '4' ? 1 : 0)}-${endMonth}T00:00:00`);
            form.elements.post_start.value = `${offset(start, -7)}T00:00`;
            form.elements.post_end.value = `${format(end)}T00:00`;
            form.elements.date_from.value = format(start);
            form.elements.date_to.value = format(end);
            form.elements.nohin_from.value = offset(start, -7);
            form.elements.nohin_to.value = offset(end, 1);
        });
    })();
</script>
</body>
</html>
