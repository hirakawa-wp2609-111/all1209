<?php
// 問1 点数の評価バッジ（if・elseif・else）
// $score の点数を表示し、点数に合った評価のバッジを表示してください。
//   80点以上：A（クラス is-a）
//   70点以上：B（クラス is-b）
//   60点以上：C（クラス is-c）
//   60点未満：D（クラス is-d）
// さらに、60点未満のときだけ、バッジの下に「再テストがあります」と表示してください。
//
// ・HTMLの中では代替構文（if: 〜 elseif: 〜 else: 〜 endif;）を使ってください。
// ・変数の値は echo で出力してください。
// ・$score を 80・79・60・59 に書き換えて、境目の点数で正しく変わるかを確かめてください。
//
// 【完成イメージ】（$score が 78 のとき）
// 「78点」の横に、青い丸の「B」が表示される
// 組み立てるHTML：
//   <p class="result-score">78点</p>
//   <span class="badge is-b">B</span>

$score = 78;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>問1 点数の評価バッジ</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>問1 点数の評価バッジ</h1>

  <div class="result">
    <!-- ここに、点数とバッジを出力する -->

  </div>

  <!-- ここに、60点未満のときだけ <p class="note">再テストがあります</p> を出力する -->

</body>
</html>
