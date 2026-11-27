<div id="flow">
    <ul>
        @foreach(['買い物カゴの確認', 'ご注文フォーム', 'ご注文の確認', 'ご注文完了'] as $label)
            @if(!$loop->first)
                <li class="arrow"><img src="{{ asset('img/' . ($step === $loop->iteration - 1 ? 'arrow.png' : 'arrow_d.png')) }}" alt=""></li>
            @endif
            <li @if($step === $loop->iteration) class="active" aria-current="step" @endif>{{ $loop->iteration }}. {{ $label }}</li>
        @endforeach
    </ul>
</div>