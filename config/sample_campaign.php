<?php

return [
    'recipient' => env('SAMPLE_CAMPAIGN_RECIPIENT'),
    'labels' => [
        'design_kbn' => '名刺デザイン', 'meishi_kbn' => '名刺種別', 'design_template_id' => 'テンプレート',
        'design_text' => 'デザインのご希望', 'company' => '会社名', 'busho' => '部署名',
        'yakushoku' => '役職', 'name' => '氏名', 'kana' => '氏名カナ・ローマ字',
        'yubin' => '郵便番号', 'todofuken' => '都道府県', 'jusho' => '住所',
        'tatemonomei' => '建物名', 'tel1' => '電話番号', 'fax' => 'FAX',
        'mail' => 'メールアドレス', 'url' => 'URL', 'kojin' => '個人情報の取扱いへの同意',
        'toiawase' => 'ご要望・お問い合わせ',
    ],
    'choices' => [
        'design_kbn' => ['現在ご利用の名刺同様のデザインで作成する', 'サンプルテンプレートから作成する', 'お任せデザインにする', 'ご希望のデザインイメージデータを送る', 'ご希望のデザインイメージを入力する'],
        'meishi_kbn' => ['たて型モノクロ', 'たて型カラー', 'よこ型モノクロ', 'よこ型カラー'],
        'kojin' => ['1' => '同意する', 'on' => '同意する', 'yes' => '同意する', 'true' => '同意する'],
    ],
    'file_labels' => ['design_file' => '名刺データ・デザインイメージ', 'logo_file' => 'ロゴ'],
];
