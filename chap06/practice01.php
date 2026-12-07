<?php
// 練習1 ふくおか餃子FES 出店案内（多次元配列）
// $shops には、出店している店の情報と、店ごとのメニューが入っています。
// この配列から必要なデータを取り出して、出店案内のページを組み立ててください。
//
// 問1 店名のナビ
//   店名を並べたリンクを作り、クリックするとその店の場所へ移動するようにしてください。
//   リンク先は「#」と店の id をつなげたものにします。
//   組み立てるHTML：
//     <li><a href="#hakata-gyozado">博多ぎょうざ堂</a></li>
//
// 問2 店ごとのメニュー
//   店ごとに <section> を作り、店名・店の紹介文・メニューの一覧を表示してください。
//   メニューは、店の 'menu' に入っている配列を foreach の中の foreach で取り出します。
//   組み立てるHTML：
//     <section class="shop" id="hakata-gyozado">
//       <h2>博多ぎょうざ堂</h2>
//       <p class="shop-info">福岡を代表する老舗餃子専門店。…</p>
//       <ul class="menu-list">
//         <li class="menu-item">
//           <span class="menu-category">餃子</span>
//           <p class="menu-name">肉汁あふれる焼き餃子</p>
//           <p class="menu-price">580円</p>
//         </li>
//         …
//       </ul>
//     </section>
//
// 問3 在庫による表示の出し分け
//   各メニューの価格の下に、在庫（'stock'）に合わせた表示を出してください。
//     在庫が0：<p class="stock is-sold-out">売り切れ</p>
//     在庫が10未満：<p class="stock is-few">残りわずか（あと8個）</p>
//     それ以外：<p class="stock">在庫あり</p>
//   在庫が9個・10個の商品で、境目が正しく出し分けられているかを確かめてください。
//
// 問4 メニューの品数
//   店名の横に、その店のメニューの品数を表示してください。
//   組み立てるHTML：
//     <h2>博多ぎょうざ堂<span class="shop-count">全4品</span></h2>
//
// 問5（発展） 注文できる商品の数
//   在庫が1個以上の商品の数を数えて、メニューの一覧の下に表示してください。
//   組み立てるHTML：
//     <p class="shop-summary">いま注文できる商品：3品</p>
//
// ・HTMLの中では代替構文（foreach: 〜 endforeach; / if: 〜 endif;）を使ってください。
// ・変数の値は echo で出力してください。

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

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>練習1 ふくおか餃子FES 出店案内</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1>ふくおか餃子FES 出店案内</h1>

    <nav>
        <ul class="shop-nav">
            <!-- 問1 ここに、店名のリンクを出力する -->
            <?php foreach ($shops as $shop): ?>
                <li><a href=#<?php echo  $shop['id']; ?>"><?php echo
                                                            $shop['name']; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- 問2〜問5 ここに、店ごとの <section> を出力する -->
    <?php foreach ($shops as $shop): ?>
        <?php 
            $orderable_count = 0; //注文可能な商品をカウントする変数
            ?>
        <section class="shop" id="<?php echo $shop['id'] ?>">
            <><?php echo $shop['name']; ?>
        <span class="shop-count">全4品</span></h2>
            <p class="shop-info"><?php echo $shop['info']; ?></p>
            <ul class="menu-list">
                <?php foreach ($shop['menu'] as $menu): ?>
                    <li class="menu-item">
                        <span class="menu-category">
                            <?php echo $menu['category']; ?></span>
                        <p class="menu-name">
                            <?php echo $menu['name']; ?></p>
                        <p class="menu-price">
                            <?php echo $menu['price']; ?></p>

                            <?php 
                            if($menu['stock'] >= 10): ?>
                           
                                <p class="stock">'在庫あり'</p>
                            
                            <?php elseif($menu['stock'] > 0): ?>
                          
                                <p class="stock is-few">残りわずか（あと<?php echo $menu['stock']; ?>個)</p>
                           
                            <?php else: ?>
                      
                                <p class="stock is-sold-out">売り切れ</p>
                            <?php echo $menu['stock']?>
                            <?php endif; ?>

                            <?php if($menu['stock'] >= 1) $orderable_count++; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="shop-summary">いま注文できる商品：<?php echo $orderable_count; ?>品</p>
        </section>
    <?php endforeach; ?>
</body>

</html>

<!-- <h2>博多ぎょうざ堂<span class="shop-count">全4品</span></h2> -->