{!! $sample['company'] ?? '' !!}
{!! $sample['busho'] ?? '' !!}　{!! $sample['name'] ?? '' !!}　様

【このメールは自動返信メールです。】

この度は、Whiz Kid Projectの名刺サンプル請求を
ご利用いただき誠にありがとうございます。

弊社担当より、折り返しご連絡をさせていただきます。

土・日・祝日のご注文の場合は、翌営業日のご連絡となります。
予め御了承下さい。


名刺サンプルのご請求内容をご確認下さい。

**********************************************************

  ご請求者情報
  
**********************************************************
  

【ご請求番号】
{!! $sample_id !!}

【会社名】
{!! $sample['company'] ?? '' !!}

【部署名】
{!! $sample['busho'] ?? '' !!}

【役職】
{!! $sample['yakushoku'] ?? '' !!}

【氏名】
{!! $sample['name'] ?? '' !!}@if(!empty($sample['name'])) 様@endif


【カナ名】
{!! $sample['kana'] ?? '' !!}@if(!empty($sample['kana'])) 様@endif


【お届け先】
〒{!! $sample['yubin'] ?? '' !!}
{!! $sample['todofuken'] ?? '' !!} {!! $sample['jusho'] ?? '' !!} {!! $sample['tatemonomei'] ?? '' !!}

【TEL】
{!! $sample['tel1'] ?? '' !!}

【FAX】
{!! $sample['fax'] ?? '' !!}

【メール】
{!! $sample['mail'] ?? '' !!}

【ご要望／お問合せ等】
{!! $sample['toiawase'] ?? '' !!}



**********************************************************

  名刺サンプル内容
  
**********************************************************

【名刺デザイン】
{!! $design !!}
@if (!empty($design_filename))
アップロードファイル名：
{!! $design_filename !!}
@elseif (!empty($design_template_id))
テンプレート名：
{!! $design_template_id !!}
@elseif (!empty($design_text))
ご要望のデザイン内容：
{!! $design_text !!}
@endif


【会社名】
{!! $meishi['company'] ?? '' !!}

【部署名】
{!! $meishi['busho'] ?? '' !!}

【役職】
{!! $meishi['yakushoku'] ?? '' !!}

【氏名】
{!! $meishi['name'] ?? '' !!}@if(!empty($meishi['name'])) 様@endif


【氏名ローマ字】
{!! $meishi['kana'] ?? '' !!}@if(!empty($meishi['kana'])) 様@endif


【住所】
〒{!! $meishi['yubin'] ?? '' !!}
{!! $meishi['todofuken'] ?? '' !!} {!! $meishi['jusho'] ?? '' !!} {!! $meishi['tatemonomei'] ?? '' !!}

【TEL】
{!! $meishi['tel1'] ?? '' !!}

【FAX】
{!! $meishi['fax'] ?? '' !!}

【メール】
{!! $meishi['mail'] ?? '' !!}

【URL】
{!! $meishi['url'] ?? '' !!}

【ロゴ】
@if (!empty($logo_filename))
ロゴファイル名：	
{!! $logo_filename !!}
@endif

**********************************************************


万が一折り返しの連絡がない場合は、お手数ですが、
下記あてご連絡くださいますようお願い申し上げます。
お問合せ　info@wkp.co.jp


◆Whiz Kid Project--------------------------
有限会社ウィズキッドプロジェクト
〒113-0031 東京都文京区根津2-23-5
TEL:03-3828-7253　FAX:03-3828-7254
HP: https://www.wkp.co.jp
E-mail: info@wkp.co.jp
------------------------------------------◇
