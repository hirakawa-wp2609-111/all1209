<?php
// 練習1 ふくおか餃子FES 出店案内（関数）
// 6章の練習問題で作った出店案内を、関数を使って書き直し、新しい欄を加えます。
// 問1〜問6の関数を、それぞれの問題文の下に書いてください。
//
// ・関数名と引数・戻り値の型は、問題文に書いてある形のとおりにしてください。
// ・関数の中では、関数の外の変数（$shops・$order など）は使えません。必要なデータは引数で受け取ります。
// ・関数名・変数名はスネークケース（単語を _ でつなぐ）で付けてください。
// ・HTMLの中では代替構文（foreach: 〜 endforeach; / if: 〜 endif;）を使ってください。
// ・関数ができたら、【確かめ方】の1行を一時的に書いて、結果を確かめてから使いましょう。

$shops = [
    [
        'id' => 'hakata-gyozado',
        'name' => '博多ぎょうざ堂',
        'info' => '福岡を代表する老舗餃子専門店。国産豚とキャベツを使用し、ひとつひとつ手包みで仕上げています。',
        'menu' => [
            ['name' => '肉汁あふれる焼き餃子', 'category' => '餃子', 'price' => 580, 'stock' => 24],
            ['name' => 'ひとくち鉄鍋餃子', 'category' => '餃子', 'price' => 650, 'stock' => 0],
            ['name' => '博多酢もつ', 'category' => 'サイド', 'price' => 400, 'stock' => 8],
            ['name' => '八女茶ソーダ', 'category' => 'ドリンク', 'price' => 350, 'stock' => 30],
        ],
    ],
    [
        'id' => 'mushimushiya',
        'name' => '中華食堂 蒸々屋',
        'info' => '優しい味わいの蒸し料理を得意とする中華食堂。ふっくら蒸し上げた餃子や点心が好評です。',
        'menu' => [
            ['name' => 'ふっくら蒸しあげ餃子', 'category' => '餃子', 'price' => 520, 'stock' => 15],
            ['name' => 'ぷりぷり海老蒸し餃子', 'category' => '餃子', 'price' => 580, 'stock' => 5],
            ['name' => '手包み肉まん', 'category' => 'サイド', 'price' => 350, 'stock' => 0],
            ['name' => 'ふわふわマーラーカオ', 'category' => 'スイーツ', 'price' => 300, 'stock' => 12],
        ],
    ],
    [
        'id' => 'mediterraneo',
        'name' => 'Mediterraneo Gyoza',
        'info' => '地中海の食文化を融合した創作餃子専門店。オリーブやハーブを使った新感覚の餃子が人気です。',
        'menu' => [
            ['name' => 'お口に広がる地中海の風', 'category' => '餃子', 'price' => 720, 'stock' => 9],
            ['name' => '海老とバジルのジェノベーゼ餃子', 'category' => '餃子', 'price' => 750, 'stock' => 10],
            ['name' => 'レモンチーズのデザート餃子', 'category' => 'スイーツ', 'price' => 480, 'stock' => 3],
            ['name' => '自家製レモネード', 'category' => 'ドリンク', 'price' => 450, 'stock' => 20],
        ],
    ],
    [
        'id' => 'sekiryu',
        'name' => '辛味房 赤龍',
        'info' => '本格四川の技を受け継ぐ辛味料理専門店。花椒を効かせた餃子が人気で、辛党ファンが多数来店します。',
        'menu' => [
            ['name' => 'しびうまラー油餃子', 'category' => '餃子', 'price' => 620, 'stock' => 0],
            ['name' => '麻婆餃子', 'category' => '餃子', 'price' => 680, 'stock' => 18],
            ['name' => '赤龍のよだれ鶏', 'category' => 'サイド', 'price' => 500, 'stock' => 1],
            ['name' => 'ひんやり豆花', 'category' => 'スイーツ', 'price' => 350, 'stock' => 0],
        ],
    ],
];

$order = [
    ['name' => '肉汁あふれる焼き餃子', 'quantity' => 2],
    ['name' => 'ふわふわマーラーカオ', 'quantity' => 1],
    ['name' => '自家製レモネード', 'quantity' => 3],
];

// ===== 前半：6章の出店案内を関数で書き直す =====
include 'functions.php';
// 問1 価格の表示
// format_price(int $price): string
// 価格の数値を受け取り、3桁ごとにカンマを入れて「円」を付けた文字列を返してください（number_format() を使う）。
// できたら、HTMLの価格の表示（<p class="menu-price">）を format_price() を使う形に書き換えてください。
// 【確かめ方】echo format_price(1280); で「1,280円」と表示されればOK

//echo format_price(1280000000000);

// 問2 在庫の表示
// make_stock_label(int $stock, int $few = 10): string
// 在庫の数を受け取り、6章の問3と同じ <p> のHTMLを文字列で返してください。
// 「残りわずか」にする境目は、2つめの引数 $few（省略したときは10）を使います。
//   在庫が0：<p class="stock is-sold-out">売り切れ</p>
//   在庫が$few未満：<p class="stock is-few">残りわずか（あと8個）</p>
//   それ以外：<p class="stock">在庫あり</p>
// できたら、HTMLの if 〜 endif; の部分を make_stock_label() を使う形に書き換えてください。
// 【確かめ方】echo make_stock_label(8); で「残りわずか（あと8個）」、echo make_stock_label(8, 5); で「在庫あり」


// 問3 注文できる商品の数
// count_orderable(array $menu): int
// 1店舗分のメニューの配列を受け取り、在庫が1個以上の商品の数を返してください。
// できたら、HTMLの $orderable を使っている部分を count_orderable() を使う形に書き換えてください。
// 【確かめ方】echo count_orderable($shops[0]['menu']); で「3」と表示されればOK

// ===== 後半：配列を加工する関数 =====

// 問4 いちばん安い商品
// find_cheapest_item(array $menu): array
// 1店舗分のメニューの配列を受け取り、いちばん価格の安い商品（連想配列）を返してください。
// 同じ価格の商品があるときは、先に出てくる方を返します。売り切れの商品も対象にします。
// できたら、各店の「いま注文できる商品」の下に、次のHTMLを出力してください。
//   <p class="shop-cheapest">いちばん安い商品：八女茶ソーダ（350円）</p>
// 【確かめ方】var_dump(find_cheapest_item($shops[1]['menu'])); で「ふわふわマーラーカオ」の連想配列が表示されればOK


// 問5 区分ごとの商品を集める
// collect_items_by_category(array $shops, string $category): array
// 全店舗の配列と区分（「スイーツ」など）を受け取り、その区分の商品だけを集めた新しい配列を返してください。
// 集めた商品には、キー 'shop' で店名を加えます（例：['name' => 'ふわふわマーラーカオ', …, 'shop' => '中華食堂 蒸々屋']）。
// できたら、変数 $sweets にスイーツの商品を集め、HTMLの「スイーツ特集」に一覧を出力してください。
//   <h2>スイーツ特集<span class="shop-count">全3品</span></h2>
//   一覧の1品分は、店ごとのメニューと同じ形で、<span class="menu-category"> に区分ではなく店名を入れます。
// 【確かめ方】var_dump(collect_items_by_category($shops, 'スイーツ')); で3品が表示されればOK


// 問6（発展） 注文の合計
// calc_order_total(array $shops, array $order): int
// 全店舗の配列と注文の配列（$order）を受け取り、注文の合計金額を返してください。
// 注文の配列には商品名と個数しかないので、商品名から価格を探す必要があります。
// 商品名から商品を探す処理は、別の関数（例：find_item(array $shops, string $name): array）に分けてもかまいません。
// できたら、HTMLの「注文の合計」に、次のHTMLを出力してください（合計は format_price() で表示します）。
//   <p class="order-total">合計：2,810円</p>
// 【確かめ方】echo calc_order_total($shops, $order); で「2810」と表示されればOK



// 問5 ここで $sweets にスイーツの商品を集める

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>練習1 ふくおか餃子FES 出店案内（関数）</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>ふくおか餃子FES 出店案内</h1>

  <nav>
    <ul class="shop-nav">
      <?php foreach ($shops as $shop): ?>
        <li><a href="#<?php echo $shop['id']; ?>"><?php echo $shop['name']; ?></a></li>
      <?php endforeach; ?>
      <li><a href="#sweets">スイーツ特集</a></li>
      <li><a href="#order">注文の合計</a></li>
    </ul>
  </nav>

  <?php foreach ($shops as $shop): ?>
    <section class="shop" id="<?php echo $shop['id']; ?>">
      <h2><?php echo $shop['name']; ?><span class="shop-count">全<?php echo count($shop['menu']); ?>品</span></h2>
      <p class="shop-info"><?php echo $shop['info']; ?></p>

      <?php $orderable = 0; ?>
      <ul class="menu-list">
        <?php foreach ($shop['menu'] as $item): ?>
          <li class="menu-item">
            <span class="menu-category"><?php echo $item['category']; ?></span>
            <p class="menu-name"><?php echo $item['name']; ?></p>
            <!-- 問1 format_price() を使う形に書き換える -->

            
            <p class="menu-price"><?php echo $item['price']; ?>円</p>
            <!-- 問2 ここから endif; までを make_stock_label() を使う形に書き換える -->
            <?php if ($item['stock'] === 0): ?>
              <p class="stock is-sold-out">売り切れ</p>
            <?php elseif ($item['stock'] < 10): ?>
              <p class="stock is-few">残りわずか（あと<?php echo $item['stock']; ?>個）</p>
            <?php else: ?>
              <p class="stock">在庫あり</p>
            <?php endif; ?>
          </li>
          <!-- 問3 $orderable を使っている部分を count_orderable() を使う形に書き換える -->
          <?php if ($item['stock'] > 0): ?>
            <?php $orderable++; ?>
          <?php endif; ?>
          <?php var_dump(count(array_filter($shop['menu'],function($menu){
            if($menu['stock']>0)
              return $menu;} ))) ?>
        <?php endforeach; ?>
      </ul>
      <p class="shop-summary">いま注文できる商品：<?php echo $orderable; ?>品</p>

      <!-- 問4 ここに、いちばん安い商品を出力する -->
<?php $cheapest = find_cheapest_item($shop['menu']);

?>
<p class="shop-cheapest">いちばん安い商品：<?php echo $cheapest['name'] ?> (<?php echo format_price($cheapest['price'])?></p>
    </section>
  <?php endforeach; ?>

  <section class="feature" id="sweets">
    <!-- 問5 ここに、見出しとスイーツの商品の一覧を出力する -->
<h2>スイーツ特集<span class="shop-count">全3品</span></h2>
  
</section>

  <section class="feature" id="order">
    <h2>注文の合計</h2>
    <table class="order">
      <tr>
        <th>商品名</th>
        <th>個数</th>
      </tr>
      <?php foreach ($order as $line): ?>
        <tr>
          <td><?php echo $line['name']; ?></td>
          <td><?php echo $line['quantity']; ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <!-- 問6 ここに、注文の合計を出力する -->
<?php $total = calc_order_total($shops,$order);?>
<p class="order-total">合計:<?php echo format_price($total); ?></p>
  </section>
</body>
</html>
