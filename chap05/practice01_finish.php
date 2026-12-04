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

$score = 59;
$class_name = '';
$grade = '';
if ($score >= 80) {
  $class_name = 'a';
  $grade = 'A';
} else if ($score >= 70) {
  $class_name = 'b';
  $grade = 'C';
} else if ($score >= 60) {
  $class_name = 'c';
  $grade = 'C';
} else {
  $class_name = 'd';
  $grade = 'D';
}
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
    <?php if ($score >= 80): ?>
      <p class="result-score"><?php echo $score; ?>点</p>
      <span class="badge is-a">A</span>
    <?php elseif ($score >= 70): ?>
      <p class="result-score"><?php echo $score; ?>点</p>
      <span class="badge is-b">B</span>
    <?php elseif ($score >= 60): ?>
      <p class="result-score"><?php echo $score; ?>点</p>
      <span class="badge is-c">C</span>
    <?php else: ?>
      <p class="result-score"><?php echo $score; ?>点</p>
      <span class="badge is-d">D</span>
      <p class="note">再テストがあります</p>
    <?php endif; ?>
  </div>

  <div class="result">
    <p class="result-score"><?php echo $score; ?>点</p>
    <span class="badge is-<?php echo $class_name; ?>"><?php echo $grade; ?></span>
    <?php if ($score < 60): ?>
      <p class="note">再テストがあります</p>
    <?php endif; ?>
  </div>

  <!-- ここに、60点未満のときだけ <p class="note">再テストがあります</p> を出力する -->

</body>

</html>