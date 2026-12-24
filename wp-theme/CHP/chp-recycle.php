<?php
defined('ABSPATH') || exit;
// These three full-page templates share a single layout and price loader.
remove_action('wp_enqueue_scripts','chp_enqueue_styles');
$home = esc_url(home_url('/'));
$price = esc_url(home_url('/prices/'));
$corp = esc_url(home_url('/corporate/'));
$media = esc_url(get_stylesheet_directory_uri().'/assets/images/');
$line = 'https://lin.ee/oHnlYya';
$map = 'https://www.google.com/maps?q=34.8476305,135.7646817';
$tel = 'tel:0756002874';
$hours = '7:30〜18:00';
$closed = '日曜定休';
$meta = [
 'top'=>['京都の金属買取・鉄くずの持ち込み｜城陽市の株式会社CHP','京都府城陽市で鉄くず・銅・電線・アルミ・ステンレスを現金買取。持ち込みは月〜土曜の7:30〜18:00、日曜定休です。京都府内の工場や工事現場からの定期回収・大口買取は、品目と量に応じてご相談ください。'],
 'prices'=>['京都・城陽の金属買取価格｜鉄・銅・電線・アルミの単価｜株式会社CHP','城陽市の金属リサイクルセンターの買取価格表です。鉄くず、ピカ銅、並銅、電線、アルミ、ステンレスなどの単価と更新日を確認し、重さから買取額の目安を計算できます。'],
 'corporate'=>['京都のスクラップ回収｜工場の定期回収・大口買取｜株式会社CHP','京都府内の工場・工事現場で出る鉄やアルミの端材、電線、機械設備などを査定。品目と量に応じて、定期回収や単発の大口買取、コンテナ設置のご相談を承ります。']
];
[$title,$description]=$meta[$chp_page];
$is_top=$chp_page==='top';
$is_corp=$chp_page==='corporate';
$is_price=$chp_page==='prices';
$preview=defined('CHP_PRIVATE_REVIEW') && CHP_PRIVATE_REVIEW;
add_filter('pre_get_document_title', static function() use ($title){return $title;}, 100);
$icons=[
 'phone'=>'<path d="M5 3h3l2 5-2 2a16 16 0 0 0 6 6l2-2 5 2v3a2 2 0 0 1-2 2A18 18 0 0 1 3 5a2 2 0 0 1 2-2Z"/>',
 'pin'=>'<path d="M20 10c0 5.6-8 12-8 12S4 15.6 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/>',
 'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>',
 'calc'=>'<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 11h.2M12 11h.2M16 11h.2M8 15h.2M12 15h.2M16 15v3M8 18h.2M12 18h.2"/>',
 'tag'=>'<path d="m3 3 9 .05 9.1 9.1-9 9L3 12Z"/><circle cx="8" cy="8" r="1.4"/>',
 'chat'=>'<path fill="currentColor" stroke="none" d="M12 2C5.9 2 1 5.9 1 10.9c0 4.5 4 8 9 8.7.7.1.9.3.8 1l-.2 1.5c-.05.6.3.75.9.45C15 21.1 23 15.3 23 10.9 23 5.9 18.1 2 12 2Z"/><path stroke="var(--bubble,#087c43)" stroke-width="1.7" d="M7.5 11h.2M11.9 11h.2M16.3 11h.2"/>',
 'truck'=>'<path d="M2 17h2m4 0h8m4 0h2v-6l-4-4h-4M2 14V4h12v13M14 11h8"/><circle cx="6" cy="17" r="2.3"/><circle cx="18" cy="17" r="2.3"/>',
 'factory'=>'<path d="M2 21V9l6 4V9l6 4V9l3 2 1-8h3l1 18ZM6 17h1m4 0h1m4 0h1"/>',
 'home'=>'<path d="M3 11 12 3l9 8M5 10v11h5v-7h4v7h5V10"/>',
 'copy'=>'<rect x="8" y="8" width="13" height="13" rx="2"/><path d="M15 5V3H3v12h2"/>',
 'close'=>'<path d="m5 5 14 14M19 5 5 19"/>',
 'menu'=>'<path d="M2 5h20M2 12h20M2 19h20"/>',
 'search'=>'<circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/>',
 'refresh'=>'<path d="M21 5v6h-6M3 19v-6h6M4 8a9 9 0 0 1 16.6 2.2M20 16a9 9 0 0 1-16.6-2.2"/>',
 'list'=>'<path d="M9 5h12M9 12h12M9 19h12M3 5h1M3 12h1M3 19h1"/>'
];
$ico=static function($name) use ($icons){return '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.95" stroke-linecap="round" stroke-linejoin="round">'.$icons[$name].'</svg>';};
$brand='<span class="brand"><span class="symbol"><img src="'.$media.'logo.png" width="90" height="90" alt=""></span><span><small>株式会社CHP</small>金属リサイクルセンター</span></span>';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<?php if ($preview): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
<?php if (!current_theme_supports('title-tag')): ?><title><?=esc_html($title)?></title><?php endif; ?>
<meta name="description" content="<?=esc_attr($description)?>">
<meta property="og:title" content="<?=esc_attr($title)?>">
<meta property="og:description" content="<?=esc_attr($description)?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="ja_JP">
<meta property="og:site_name" content="株式会社CHP 金属リサイクルセンター">
<meta property="og:url" content="<?=$is_top ? $home : ($is_corp ? $corp : $price)?>">
<meta property="og:image" content="<?=$media?>copper.webp">
<meta name="theme-color" content="#082545">
<?php if ($is_top): ?><link rel="preload" as="image" href="<?=$media?>copper.webp"><?php endif; ?>
<?php if (!$preview):
$root = home_url('/');
$page_url = $is_top ? $root : home_url($is_corp ? '/corporate/' : '/prices/');
$business = [
    '@type'=>'LocalBusiness', '@id'=>$root.'#business',
    'name'=>'株式会社CHP 金属リサイクルセンター', 'legalName'=>'株式会社CHP',
    'url'=>$root, 'telephone'=>'+81-75-600-2874',
    'logo'=>get_stylesheet_directory_uri().'/assets/images/logo.png',
    'image'=>get_stylesheet_directory_uri().'/assets/images/copper.webp',
    'address'=>[
        '@type'=>'PostalAddress', 'postalCode'=>'610-0121', 'addressRegion'=>'京都府',
        'addressLocality'=>'城陽市', 'streetAddress'=>'寺田金尾60-6', 'addressCountry'=>'JP'
    ],
    'hasMap'=>$map,
    'geo'=>['@type'=>'GeoCoordinates', 'latitude'=>34.8476305, 'longitude'=>135.7646817],
    'openingHoursSpecification'=>[[
        '@type'=>'OpeningHoursSpecification',
        'dayOfWeek'=>['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
        'opens'=>'07:30', 'closes'=>'18:00'
    ]]
];
$site = [
    '@type'=>'WebSite', '@id'=>$root.'#website', 'url'=>$root, 'inLanguage'=>'ja',
    'name'=>$business['name'], 'alternateName'=>'株式会社CHP',
    'publisher'=>['@id'=>$business['@id']]
];
$webpage = [
    '@type'=>'WebPage', '@id'=>$page_url.'#webpage', 'url'=>$page_url,
    'name'=>$title, 'description'=>$description, 'inLanguage'=>'ja',
    'isPartOf'=>['@id'=>$site['@id']], 'about'=>['@id'=>$business['@id']]
];
$graph = [$business, $site];
if (!$is_top) {
    $webpage['breadcrumb'] = ['@id'=>$page_url.'#breadcrumb'];
    $graph[] = [
        '@type'=>'BreadcrumbList', '@id'=>$page_url.'#breadcrumb',
        'itemListElement'=>[
            ['@type'=>'ListItem', 'position'=>1, 'name'=>'ホーム', 'item'=>$root],
            ['@type'=>'ListItem', 'position'=>2, 'name'=>$is_corp ? '法人のお客様' : '買取価格', 'item'=>$page_url]
        ]
    ];
}
if ($is_corp) {
    $webpage['mainEntity'] = ['@id'=>$page_url.'#pickup'];
    $graph[] = [
        '@type'=>'Service', '@id'=>$page_url.'#pickup', 'url'=>$page_url,
        'name'=>'工場・工事現場の金属スクラップ回収', 'description'=>$description,
        'provider'=>['@id'=>$business['@id']],
        'areaServed'=>['@type'=>'AdministrativeArea', 'name'=>'京都府']
    ];
}
$graph[] = $webpage;
?>
<script type="application/ld+json"><?=wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)?></script>
<?php endif; ?>
<?php wp_head(); ?>
<style>
:root{--sheet:url("<?=$media?>materials.webp")}
<?php readfile(__DIR__.'/assets/chp-joyo.css'); ?>
</style>
</head>
<body <?php body_class('chp'); ?> data-page="<?=$chp_page?>">
<?php wp_body_open(); ?>
<a href="#main" class="skip">本文へ移動</a>
<header class="mast">
 <div class="wrap head">
  <a class="identity" href="<?=$home?>"><?=$brand?></a>
  <button id="toggle" type="button" aria-controls="mainnav" aria-expanded="false" aria-label="メニューを開く"><?=$ico('menu')?><?=$ico('close')?></button>
  <nav id="mainnav" aria-label="メインメニュー">
    <a href="<?=$price?>" <?=$is_price?'aria-current="page"':''?>>買取価格</a>
    <a href="<?=$home?>#items">買取品目</a>
    <a href="<?=$corp?>" <?=$is_corp?'aria-current="page"':''?>>法人のお客様</a>
    <a href="#access">アクセス</a>
  </nav>
  <a class="hotline" href="<?=$tel?>"><b><?=$ico('phone')?>075-600-2874</b><span><?=$hours?>　<?=$closed?></span></a>
  <a class="btn green header-line" href="<?=$line?>" data-line target="_blank" rel="noopener"><?=$ico('chat')?>LINEで無料査定</a>
 </div>
</header>
<main id="main">
<?php if ($is_top): ?>
<section class="hero">
 <div class="hero-photo"><img src="<?=$media?>copper.webp" alt="銅線や銅管をまとめて査定するイメージ" width="1536" height="1024" fetchpriority="high"><span>買取品のイメージ</span></div>
 <div class="wrap hero-in">
  <div class="eyebrow"><?=$ico('pin')?>京都府城陽市<span></span>持ち込み・出張買取</div>
  <h1>工場・工事現場の<br>金属スクラップ<em>買取</em></h1>
  <p>鉄くず・銅線・アルミの端材をまとめて現金買取。<br class="wide">週1回・月1回の定期回収やコンテナ設置にも対応。</p>
  <div class="actions">
   <a class="btn orange" href="<?=$corp?>#inquiry"><?=$ico('truck')?>定期回収・大口のご相談</a>
   <a class="btn outline" href="<?=$price?>"><?=$ico('calc')?>買取価格を見る</a>
  </div>
 </div>
</section>
<section class="wrap market" id="market">
 <div class="rowtitle"><h2>主な金属の買取価格</h2><a class="textlink" href="<?=$price?>"><?=$ico('list')?>全品目の価格を見る</a></div>
 <div class="quotes">
 <?php foreach([['銅（ピカ銅）','銅（ピカ銅）','cu'],['アルミ','アルミ','al'],['ステンレス','ステンレス','sus'],['鉄','鉄','fe']] as [$key,$name,$cls]): ?>
 <a href="<?=$price?>?item=<?=rawurlencode($key)?>" class="quote" data-metal="<?=$key?>"><span class="sample <?=$cls?>" aria-hidden="true"></span><span class="q-info"><strong><?=$name?></strong><span class="value">単価を確認</span><small>買取価格一覧</small></span></a>
 <?php endforeach; ?>
 </div>
 <p class="fine" id="quote-note" role="status">買取価格は相場や品物の状態によって変わります。品目を選ぶと概算を計算できます。</p>
</section>
<section class="tint" id="items"><div class="wrap block">
 <h2>京都・城陽の金属買取と出張回収</h2>
 <div class="duo">
  <article class="audience"><div class="scene factory" role="img" aria-label="工場の金属端材のイメージ"></div><div>
   <h3><?=$ico('factory')?>工場・工事現場の金属</h3>
   <p>鉄やアルミの端材、銅、真鍮、電線、モーターなどを買い取ります。京都府内の出張回収は、品目と量に応じてご相談ください。</p>
   <a class="textlink" href="<?=$corp?>">工場の定期回収・大口買取の見積もり</a></div>
  </article>
  <article class="audience"><div class="scene house" role="img" aria-label="自転車と家庭の小型家電のイメージ"></div><div>
   <h3><?=$ico('home')?>ご家庭の金属製品・家電</h3>
   <p>自転車、工具、鍋、脚立、農機具、電子レンジ、炊飯器、扇風機など。動かなくても、写真でご相談いただけます。</p>
   <a class="textlink" href="#line-section" data-event="household">写真査定の手順を見る</a></div>
  </article>
 </div>
 <p class="bizprompt"><a class="btn navy" href="<?=$corp?>#inquiry"><?=$ico('truck')?>定期回収・大口買取の見積もり相談</a></p>
 <div class="conditions" id="fees"><p><strong>別途お見積もり（有料）</strong>木材・家具、布団、じゅうたん、ホイールのないタイヤ</p><p><strong>お引き取りできないもの</strong>生ごみ、液体類、危険物</p></div>
</div></section>
<?php elseif ($is_price): ?>
<div class="pageintro"><div class="wrap">
 <p><a href="<?=$home?>">ホーム</a>　/　買取価格</p>
 <h1>金属スクラップの買取価格</h1>
 <p>京都府城陽市の金属リサイクルセンターの買取価格です。品目を選び、重さを入力すると概算がわかります。</p>
 <a class="biz-direct" href="<?=$corp?>#inquiry"><?=$ico('truck')?> 定期回収・大口買取の見積もり相談</a>
</div></div>
<section id="price-section" class="wrap priceblock">
 <div class="rowtitle"><h2>品目別の買取単価</h2><button id="retry" class="textlink" type="button"><?=$ico('refresh')?>価格を再取得</button></div>
 <div class="filter">
 <label class="search"><?=$ico('search')?><input type="search" id="search" aria-label="品目名で検索" placeholder="品目を検索（例　銅、電線、アルミ）"></label>
 <div class="chips" role="group" aria-label="カテゴリー"><?php foreach(['すべて','金属','電線・ケーブル','機械・家電','その他'] as $i=>$name): ?><button type="button" class="chip" aria-pressed="<?=$i?'false':'true'?>"><?=$name?></button><?php endforeach;?></div>
 </div>
 <p class="fine" id="status" role="status">買取価格を確認しています。</p>
 <noscript><p>価格の照会にはJavaScriptが必要です。お電話でもご確認いただけます。</p></noscript>
 <div class="tablebox" id="result" hidden><table><thead><tr><th>品目</th><th>買取単価</th><th>更新日</th><th>備考</th><th>お見積もり</th></tr></thead><tbody id="rows"></tbody></table></div>
 <div id="empty" class="empty" hidden><p>お探しの品物は写真でご相談ください。</p><button id="clear" class="textlink" type="button">絞り込みを解除</button></div>
 <p class="fine">品目ごとに単価の更新日が異なります。相場、汚れ、異物の混在、回収条件で金額は変わります。お持ち込み前に当日の単価をご確認ください。</p>
 <p class="aside-link"><a class="textlink" href="<?=$corp?>"><?=$ico('truck')?>大量の持ち込み・定期回収のご相談</a></p>
</section>
<section class="tint" id="price-guide"><div class="wrap block">
 <h2>買取価格表の見方</h2>
 <dl class="types">
  <dt>鉄くず・アルミ・ステンレス</dt><dd>鉄くずは「鉄」の欄をご覧ください。異なる金属をまとめて売るときは、種類ごとに重さを入力し、それぞれの概算額を足してください。</dd>
  <dt>銅・電線・ケーブル</dt><dd>ピカ銅と並銅では単価が異なります。被覆付きの電線は「電線・ケーブル」「VA線」「一本線」など、種類によって査定が変わります。判断に迷う場合は、全体と表面の印字が分かる写真をお送りください。</dd>
  <dt>単価・時価</dt><dd>「円/kg」は1kgあたりの買取価格です。「時価」の品物は状態を確認して個別に査定します。工場や工事現場での回収をご希望の場合は、所在地とおおよその量もお知らせください。</dd>
 </dl>
 <p class="aside-link"><a class="textlink" href="<?=$corp?>">京都府内のスクラップ回収の条件を見る</a></p>
</div></section>
<?php else: ?>
<section class="company"><div class="wrap company-in">
 <div><p class="path"><a href="<?=$home?>">ホーム</a>　/　法人のお客様</p>
 <h1>工場・工事現場の<br>金属スクラップ回収</h1>
 <p>京都府内の出張回収は、品目と量に応じてご相談ください。<br>毎月出る端材から、設備の入れ替えで出る機械まで査定します。</p>
 <div class="actions"><a href="#inquiry" class="btn orange"><?=$ico('truck')?>回収の見積もり相談</a><a class="btn outline" href="<?=$price?>"><?=$ico('tag')?>買取価格を見る</a></div></div>
 <div class="scene factory" role="img" aria-label="工場でまとめた金属のイメージ"><span>回収品のイメージ</span></div>
</div></section>
<section class="wrap block service"><h2>定期回収・単発の回収と持ち込み</h2>
 <div class="methods">
 <?php foreach([['定期回収','毎週・毎月など、工場で端材が出るペースに合わせて回収日を調整します。'],['スポット回収','設備の更新、倉庫の整理、工事の完了など、一度にまとまった量が出るときに。'],['コンテナ設置','工場内でスクラップを保管し、満杯になったら回収。設置場所とサイズをご相談ください。'],['持ち込み','自社便で城陽のセンターへ。大型の設備や大量の持ち込みは、事前にご連絡ください。']] as [$name,$body]): ?>
 <article><h3><?=$name?></h3><p><?=$body?></p><a class="textlink" href="#inquiry" data-method="<?=$name?>"><?=$name?>を相談する</a></article>
 <?php endforeach; ?>
 </div>
 <dl class="types"><dt>鉄・鉄スクラップ</dt><dd>H鋼、アングル、パイプ、プレス材、切断材、産業機械</dd><dt>非鉄金属など</dt><dd>銅、真鍮、アルミ板・押出材・ダイカスト、ステンレス、鉛、亜鉛、ニッケル</dd><dt>電気・機械設備</dt><dd>電線、被覆線、モーター、ポンプ、工具、コンプレッサー</dd></dl>
</section>
<section class="tint" id="inquiry"><div class="wrap block request">
<div><h2>定期回収・大口買取のご相談</h2><p>分かる範囲でご記入ください。相談文をコピーしてLINEに貼り付け、全体が分かる写真を添えてください。</p><p>内容を確認し、必要に応じて現場を拝見します。お見積もりにご納得いただけたら、回収日を調整します。</p>
<a class="textlink" href="<?=$tel?>"><?=$ico('phone')?>電話で相談　075-600-2874</a></div>
<div class="builder">
<label>ご希望の方法<select id="method"><?php foreach(['定期回収','スポット回収','コンテナ設置','持ち込み','相談して決めたい'] as $m): ?><option><?=$m?></option><?php endforeach; ?></select></label>
<label>品目とおおよその量<input id="material" maxlength="100" placeholder="例　鉄の端材が月に約500kg"></label>
<label id="interval">回収頻度のご希望<select id="frequency"><option>相談して決めたい</option><option>週1回</option><option>月2回</option><option>月1回</option><option>コンテナが満杯になったとき</option></select></label>
<label>工場・現場のある市区町村<input id="area" maxlength="60" placeholder="例　京都府城陽市"></label>
<label>LINEに貼り付ける相談文<textarea id="draft" rows="6" readonly></textarea></label>
<div class="actions"><button type="button" class="btn navy" data-copy="draft"><?=$ico('copy')?>相談文をコピー</button><a href="<?=$line?>" target="_blank" rel="noopener" class="btn green" data-line><?=$ico('chat')?>LINEを開く</a></div>
<small role="status" class="feedback">このページから自動送信されることはありません。</small>
</div></div></section>
<section class="wrap block faq" id="pickup-guide">
 <h2>工場・工事現場からのよくあるご相談</h2>
 <details open><summary>京都府内なら、どこまで回収に来てもらえますか？</summary><p>京都府内では、金属の種類と量に応じて出張回収のご相談を承ります。まずは工場や現場の市区町村と、何がどれくらいあるかをお知らせください。搬出経路や積み込みの条件も確認し、回収の可否と費用の有無をご案内します。自社便での<a href="#access">持ち込み先は城陽市寺田金尾</a>です。</p></details>
 <details><summary>毎月出る端材の重さが分かりません。定期回収の相談はできますか？</summary><p>例えば「鉄の切断材が毎月、台車に2台分」「アルミの端材が週に3箱」のように、容器の大きさや数と、たまるまでの期間をお伝えください。置き場の写真があると、回収の頻度やコンテナの設置について相談しやすくなります。<a href="#inquiry">定期回収の相談文を作る</a></p></details>
 <details><summary>電気工事で余った電線を、現場の引き渡し前に売りたいのですが？</summary><p>一度だけの回収は「スポット回収」をお選びください。電線の種類や巻き数、回収希望日、車を横付けできるかを添えてご相談ください。単価の目安は<a href="<?=$price?>">電線・ケーブルの買取価格表</a>で確認できます。</p></details>
</section>
<?php endif; ?>
<?php if ($is_top): ?>
<section class="wrap block faq" id="visit">
 <h2>持ち込み・出張査定のよくある質問</h2>
 <details><summary>初めて持ち込みます。どこに行けばいいですか？</summary><p>京都府城陽市寺田金尾60-6の金属リサイクルセンターへお越しください。買取できるか不安なものは、出発前に写真をお送りください。現物を確認して査定し、金額にご納得いただけたら現金でお支払いします。<a href="#access">持ち込み先を確認する</a></p></details>
 <details><summary>重くて運べない機械も見てもらえますか？</summary><p>出張査定をご相談いただけます。品物の全体写真、大きさ、設置場所の市区町村、搬出経路をお知らせください。お伺いできるか、費用がかかるかを確認します。</p></details>
 <details><summary>何の金属か分かりません。さびや油汚れがあっても売れますか？</summary><p>材質が分からなくても、さびや油汚れがあっても査定できます。全体と気になる部分の写真をLINEでお送りください。状態や付着物によって、買取の可否や金額が変わります。</p></details>
 <details><summary>工場で毎月出る端材を回収してもらえますか？</summary><p>京都府内の工場から出る端材は、品目と量に応じて定期回収のご相談を承ります。ご希望の頻度やコンテナの設置場所もお知らせください。<a href="<?=$corp?>#inquiry">定期回収を相談する</a></p></details>
</section>
<?php endif; ?>
<section id="line-section" class="contact">
 <div class="wrap contact-in">
 <div class="pitch"><h2><?=$is_corp?'現場の写真で回収のご相談':'写真でかんたん、LINE査定'?></h2>
 <p>品物の全体が写る写真をお送りください。<br>おおよその量と、持ち込みか回収希望かも添えるとスムーズです。</p>
 <div class="actions"><a class="btn green" href="<?=$line?>" data-line target="_blank" rel="noopener"><?=$ico('chat')?>LINEで無料査定</a><a class="btn outline" href="<?=$tel?>"><?=$ico('phone')?>075-600-2874</a></div></div>
 <div class="scan"><img src="<?=$media?>line-chp.png" width="132" height="132" loading="lazy" alt="CHPのLINE友だち追加用QRコード"><span>スマホで読み取る</span></div>
 </div>
</section>
<section id="access" class="wrap block access">
 <div><h2>持ち込み先・営業時間</h2>
 <p><b>株式会社CHP　金属リサイクルセンター</b></p>
 <p><?=$ico('pin')?>〒610-0121　京都府城陽市寺田金尾60-6</p>
 <p><?=$ico('clock')?><?=$hours?>　<?=$closed?></p>
 <p><a href="<?=$tel?>"><?=$ico('phone')?>075-600-2874</a></p></div>
 <div class="directions"><a class="btn navy" href="<?=$map?>" target="_blank" rel="noopener noreferrer"><?=$ico('pin')?>Googleマップで場所を見る</a>
 <button type="button" class="textlink" data-copy="address"><?=$ico('copy')?>住所をコピー</button>
 <span id="address" hidden>京都府城陽市寺田金尾60-6</span>
 <small class="feedback" role="status"></small></div>
</section>
</main>
<footer><div class="wrap">
 <div class="endbar"><a class="identity" href="<?=$home?>"><?=$brand?></a><nav aria-label="フッター"><a href="<?=$home?>">ホーム</a><a href="<?=$price?>">買取価格</a><a href="<?=$corp?>">法人のお客様</a><a href="#access">アクセス</a></nav></div>
 <p>古物商許可　京都府公安委員会 第611092230062号　<span>登録番号　T9130001072348</span></p><p>© <?=date('Y')?> 株式会社CHP　掲載画像はイメージです。</p>
</div></footer>
<nav class="dock" aria-label="すぐに相談">
<a href="<?=$tel?>"><?=$ico('phone')?>電話する</a><a class="green" href="<?=$line?>" target="_blank" rel="noopener" data-line><?=$ico('chat')?>LINE査定</a><a href="<?=$map?>" target="_blank" rel="noopener noreferrer"><?=$ico('pin')?>地図を開く</a>
</nav>
<?php if (!$is_corp): ?>
<dialog id="estimate" aria-labelledby="est-title">
 <div class="dialog-in">
  <div class="rowtitle"><h2 id="est-title">買取額の目安</h2><button type="button" class="dismiss" aria-label="閉じる"><?=$ico('close')?></button></div>
  <label>買取品目<select id="picked"></select></label>
  <p class="fine" id="basis"></p>
  <div id="amounts">
   <label><span id="amount-label">重さ</span><span class="num"><input type="text" inputmode="decimal" id="amount" maxlength="12" placeholder="数量を入力" autocomplete="off"><strong id="unit">kg</strong></span></label>
  </div>
  <div class="cost" aria-live="polite"><span>概算金額</span><strong id="total"></strong></div>
  <p class="fine" id="terms"></p>
  <a class="btn orange transfer" id="transfer" href="<?=$corp?>#inquiry"><?=$ico('truck')?>この品目で定期回収・大口の相談</a>
  <div class="actions"><a class="btn green" href="<?=$line?>" target="_blank" rel="noopener" data-line><?=$ico('chat')?>LINEで写真査定</a><a class="btn navy" href="<?=$tel?>"><?=$ico('phone')?>電話で確認</a></div>
  <a class="textlink" id="all-link" href="<?=$price?>">買取価格一覧を見る</a>
 </div>
</dialog>
<?php endif; ?>
<?php if ($preview && !$is_corp): ?><script type="application/json" id="preview-prices"><?=file_get_contents(__DIR__.'/review.json')?></script><?php endif; ?>
<script>
<?php readfile(__DIR__.'/assets/chp-joyo.js'); ?>
</script>
<?php wp_footer(); ?>
</body></html>
