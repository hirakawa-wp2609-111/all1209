<?php
//問１ 価格の表示
function format_price(int $price): string{
    return number_format($price) . '円';
}

//　問２　在庫の表示
function make_stock_label(int $stock, int $few = 10): string{
    
if($stock === 0){
return '<p class="stock is-sold-out">売り切れ</p>';
} elseif ($stock < $few){
    return "<p class=\"stock is-few\">残りわずか（あと{$stock}個</p>";
} else {
return '<p class = "stock">在庫あり</p>';
}
}

//　問３　
function count_orderable(array $menu): int{

return 0;
}