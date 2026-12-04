<?php
// 問3 九九の表（for の中に for）
// 1の段から $size の段までの九九を、表（table）にしてください。
//   1行目：見出しのセル（th）に 1〜$size を並べる（左上のセルは空の th）
//   2行目から：先頭のセル（th）に段の数、続くセル（td）に掛け算の答え
//   同じ数どうしを掛けたセル（1×1、2×2 …）には、クラス is-same を付ける
//
// ・HTMLの中では代替構文（for: 〜 endfor;、if: 〜 endif;）を使ってください。
// ・for 文の中に、もう1つ for 文を書きます。外側が行、内側が列です。
// ・$size を 5 に書き換えて、5×5 の表になるかを確かめてください。
//
// 【完成イメージ】（$size が 9 のとき）
// 9×9 の表ができ、左上から右下への斜めのマス（1、4、9 … 81）が黄色になる
// 組み立てるHTML（2の段の行）：
//   <tr>
//     <th>2</th>
//     <td>2</td>
//     <td class="is-same">4</td>
//     <td>6</td>
//     （18まで続く）
//   </tr>

// for($j = 1; $j <= 9; $j++):
// for($i = 1; $i <= 9; $i++):




$size = 9;
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>問3 九九の表</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <h1>問3 九九の表</h1>

  <table class="kuku">
    <!-- ここに、見出しの行と、1の段〜$size の段の行を出力する -->
    <tbody>
      <tr>
        <th></th>
        <?php for ($i = 1; $i <= $size; $i++): ?>
          <th><?php echo $i; ?></th>
        <?php endfor; ?>
      </tr>
      <?php for ($i = 1; $i <= $size; $i++): ?>
          <th><?php echo $i; ?></th>
          <!-- tdを書く -->
           <?php for($J = 1; $J <= $size; $j++): ?>
            <td <?php echo $i === $j ?  'class="is-same"' : ''; ?>><?php echo $i * $j; ?></td>
         $i * $j; ?></td>
            <?php endfor; ?>
      </tr>
  
      <!--    <th>1</th>
        <td>1</td>
        <td>2</td>
        <td>3</td>
      </tr>
      <tr>
        <th>2</th>
        <td>2</td>
        <td>4</td>
        <td>6</td>
      </tr>
      <tr>
        <th>3</th>
        <td>3</td>
        <td>6</td>
        <td>9</td>
      </tr>
      <tr>
        <th>4</th>
        <td>4</td>
        <td>8</td>
        <td>12</td>
      </tr>
      <tr>
        <th>5</th>
        <td>5</td>
        <td>10</td>
        <td>15</td>
      </tr>
      <tr>
        <th>6</th>
        <td>6</td>
        <td>12</td>
        <td>18</td>
      </tr>
      <tr>
        <th>7</th>
        <td>7</td>
        <td>14</td>
        <td>21</td>
      </tr>
      <tr>
        <th>8</th>
        <td>8</td>
        <td>16</td>
        <td>24</td>
      </tr>
      <tr>
        <th>9</th>
        <td>9</td>
        <td>18</td>
        <td>27</td>
      </tr>
 -->
      </tr>
    </tbody>
  </table>
</body>

</html>