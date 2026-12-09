<?php
//問１ 価格の表示
function format_price(int $price): string
{
    return number_format($price) . '円';
}

//　問２　在庫の表示
function make_stock_label(int $stock, int $few = 10): string
{

    if ($stock === 0) {
        return '<p class="stock is-sold-out">売り切れ</p>';
    } elseif ($stock < $few) {
        return "<p class=\"stock is-few\">残りわずか（あと{$stock}個</p>";
    } else {
        return '<p class = "stock">在庫あり</p>';
    }
}

//　問３　
function count_orderable(array $menu): int
{

    return 0;
}


















//問４　いちばん安い商品
function find_cheapest_item(array $menu): array
{
    $cheapest = $menu[0]; //一番目の商品を入れる
    // $cheapest　の価格と　$menu　内の商品の価格を比較 -> 安いほうを　$cheapestに入れる
    foreach ($menu as $item) {
        if ($item['price'] < $cheapest['price']) {
            $cheapest = $item;
        }
    }

    return $cheapest;
}


// 問5 区分ごとの商品を集める
function collect_items_by_category(array $shops, string $category): array
{
    $result = array();
    foreach ($shops as $shop) {
        //   echo $shop['name'].'<br>';
        foreach ($shop['menu'] as $menu) {
            if ($menu['category'] === $category) {
                $menu['shop'] = $menu['name'];
                //var_dump($menu);
                $result[] = $menu;
            }
            //     echo $menu['name'] . '<br>';
            //   echo $menu['category'] . '<br>';
        }
    }

    return array();
}

//問６
function find_item(array $shops, string $name): array
{
    foreach($shops as $shop){
    foreach($shop['menu'] as $item){
        if($item['name'] === $name){
             return $item;
        }
    }
  }
  return array();
}

function calc_order_total(array $shops, array $order):int
{
    $total = 0;
    foreach($order as $line){
        $item = find_item($shops,$line['name']);
       //var_dump($item);
       $total += $item['price'] * $line['quantity'];
    }
    return $total;
}