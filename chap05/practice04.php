<?php
// 問4 総合問題：生年月日のセレクトボックス（for・if）
// 年・月・日のセレクトボックスの選択肢（option）を、for 文で作ってください。
// 次の順に進めてください。
//
// (1) 年の選択肢
//     $minYear から $maxYear までの option を出力する。
//     <option value="1950">1950</option>
//     $selectedYear と同じ年の option には、selected を付ける。
//     <option value="2000" selected>2000</option>
// (2) 月の選択肢
//     1から12までの option を出力し、$selectedMonth と同じ月に selected を付ける。
// (3) 日の選択肢
//     1から31までの option を出力し、$selectedDay と同じ日に selected を付ける。
//     月によって日数が違うことは、ここでは考えなくてよい。
// (4) 年を新しい順に並べる（発展）
//     (1) を、$maxYear から $minYear へ、1ずつ減らしながら並べるように書き換える。
//
// ・HTMLの中では代替構文（for: 〜 endfor;、if: 〜 else: 〜 endif;）を使ってください。
// ・$selectedYear・$selectedMonth・$selectedDay を書き換えて、選ばれている値が変わるかを確かめてください。
//
// 【完成イメージ】（$selectedYear が 2000、$selectedMonth が 4、$selectedDay が 15 のとき）
// 3つのセレクトボックスに、はじめから「2000」「4」「15」が選ばれている

$minYear = 1950;
$maxYear = 2026;
$selectedYear = 2000;
$selectedMonth = 4;
$selectedDay = 15;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>問4 生年月日のセレクトボックス</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>問4 生年月日のセレクトボックス</h1>

  <form class="birthday">
    <p>生年月日</p>
    <label>
      <select name="year">
        <!-- ここに、年の option を出力する -->
        <?php for($year = $maxYear ; $year >= $minYear; $year--): ?>
          <option value="<?php echo $year; ?>" <?php echo $year ===
          $selectedYear ? 'selected' : '';?>><?php echo $year; ?></option>
          <?php endfor; ?>
      </select>
      年
    </label>
    <label>
      <select name="month">
        <!-- ここに、月の option を出力する -->
        <?php for($month = 1 ; $month <= 12; $month++): ?>
          <option value="<?php echo $month; ?>" <?php echo $month ===
          $selectedMonth ? 'selected' : '';?>><?php echo $month; ?>
          </option>
          <?php endfor; ?>
      </select>
      月
    </label>
    <label>
      <select name="day">
        <!-- ここに、日の option を出力する -->
 <?php for($date = 1 ; $date <= 31; $date++): ?>
          <option value="<?php echo $date; ?>" <?php echo $date ===
          $selectedDay ? 'selected' : '';?>><?php echo $day; ?>
          </option>
          <?php endfor; ?>
      </select>
      日
    </label>
  </form>
</body>
</html>
