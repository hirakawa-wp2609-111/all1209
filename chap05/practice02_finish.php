<?php
// 問2 ページ送り（for・if）
// 1ページ目から $totalPages ページ目までのページ番号を、for 文で並べてください。
//   今のページ（$currentPage）：リンクにせず <span class="is-current">3</span>
//   それ以外のページ：<a href="?page=2">2</a>
// さらに、次の「前へ」「次へ」のリンクを付けてください。
//   「前へ」：1ページ目のときは出さない。リンク先は1つ前のページ
//   「次へ」：最後のページのときは出さない。リンク先は1つ後のページ
//
// ・HTMLの中では代替構文（for: 〜 endfor;、if: 〜 endif;）を使ってください。
// ・$currentPage を 1・7 に、$totalPages を 3 に書き換えて、表示が正しく変わるかを確かめてください。
// ・リンクを押しても表示は変わりません（リンク先のページは、フォームの章で作れるようになります）。
//
// 【完成イメージ】（$currentPage が 3、$totalPages が 7 のとき）
// 「前へ 1 2 3 4 5 6 7 次へ」が並び、3だけ青く塗られている
// 組み立てるHTML：
//   <a href="?page=2">前へ</a>
//   <a href="?page=1">1</a>
//   <a href="?page=2">2</a>
//   <span class="is-current">3</span>
//   <a href="?page=4">4</a>
//   （5〜7も同じ）
//   <a href="?page=4">次へ</a>

$currentPage = 7;
$totalPages = 7;
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>問2 ページ送り</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <h1>問2 ページ送り</h1>

  <nav class="pagination">
    <!-- ここに、「前へ」・ページ番号・「次へ」を出力する -->
    <!--
      1. 全ページ分のaタグを表示 
      2. href属性とaタグの中にページ番号を表示  
      3. 現在のページだけspanにする 
      4. 前へ、次へのボタンを作る 
    -->
    <?php if ($currentPage > 1): ?>
      <a href="?page=<?php echo $currentPage - 1; ?>">前へ</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <?php if ($i === $currentPage): ?>
        <span class="is-current"><?php echo $i; ?></span>
      <?php else: ?>
        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
      <?php endif; ?>
    <?php endfor; ?>
    <?php if ($currentPage < $totalPages): ?>
      <a href="?page=<?php echo $currentPage + 1; ?>">次へ</a>
    <?php endif; ?>
    <!-- <a href="?page=2">前へ</a>
    <a href="?page=1">1</a>
    <a href="?page=2">2</a>
    <span class="is-current">3</span>
    <a href="?page=4">4</a>
    （5〜7も同じ）
    <a href="?page=4">次へ</a> -->
  </nav>
</body>

</html>