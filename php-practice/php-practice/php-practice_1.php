<?php
// Q1 変数と文字列
$name = '河野';
echo '私の名前は「'.$name.'」です。';

// Q2 四則演算
$num = 5 * 4;
echo($num);
echo($num / 2);

// Q3 日付操作
date_default_timezone_set('Asia/Tokyo'); 
                  //  デフォルトのタイムゾーンを指定
$time = date('Y年m月d日 H時i分s秒');
echo '現在の時刻は'.$time.'です。';

// Q4 条件分岐-1 if文
$device = 'windows';
if($device === 'windows'){
  echo '使用OSは、windowsです。';
}else{
  if($device === 'mac'){
    echo '使用OSは、macです。';
  }else{
    echo 'どちらでもありません。';
  }
}

// Q5 条件分岐-2 三項演算子
$age = 25;
$message = ($age < 18) ? '未成年です。':'成人です。';
echo $message;

// Q6 配列
$var = ['東京都','神奈川県','千葉県','埼玉県','栃木県','群馬県','茨城県'];
echo $var[2].'と'.$var[3].'は関東地方の都道府県です。';

// Q7 連想配列-1
$kanto = [
  '東京都' => '新宿区',
  '神奈川県' => '横浜市',
  '千葉県' => '千葉市',
  '埼玉県' => 'さいたま市',
  '栃木県' => '宇都宮市',
  '群馬県' => '前橋市',
  '茨城県' => '水戸市'
];
foreach ($kanto as $city) {
  echo $city . "\n";
}

// Q8 連想配列-2
foreach ($kanto as $ken => $capital) {   // foreachでキー（県名）と値（県庁所在地）を取り出す
  if($ken === '埼玉県'){
    echo $ken.'の県庁所在地は'.$capital.'です。';
  }
}

// Q9 連想配列-3
$kanto['鹿児島県'] = '鹿児島市';
$kanto['愛知県'] = '名古屋市';
foreach ($kanto as $ken => $capital) {
  if($ken === '東京都' || $ken === '神奈川県' || $ken === '千葉県' || $ken === '埼玉県' || $ken === '栃木県' || $ken === '群馬県' || $ken === '茨城県'){
    echo $ken."の県庁所在地は、".$capital."です。\n";
  }else{
    echo $ken."は関東地方ではありません。\n";
  }
}

// Q10 関数-1
function hello($name) {
  return $name . "さん、こんにちは。";
}

echo hello("金谷") . "\n";
echo hello("安藤") ;

// Q11 関数-2
function calcTaxInPrice($price) {
    return $price * 1.10;
}

       // 税抜き価格を変数として定義
$price = 1000;

      // 関数を実行して返り値を変数に代入
$taxInPrice = calcTaxInPrice($price);

      // 結果を表示

// Q12 関数とif文
      // 数字を奇数か偶数か判別する関数の定義
function distinguishNum($num) {
    if ($num % 2 === 0) {
        return "{$num}は偶数です。";
    } else {
        return "{$num}は奇数です。";
    }
}

      // 奇数を渡して実行
echo distinguishNum(11) . "\n";

      // 偶数を渡して実行
echo distinguishNum(24);

// Q13 関数とswitch文
      // 成績を評価する関数の定義
function evaluateGrade($grade) {
    switch ($grade) {
        case "A":
        case "B":
            return "合格です。";
        case "C":
            return "合格ですが追加課題があります。";
        case "D":
            return "不合格です。";
        default:
            return "判定不明です。講師に問い合わせてください。";
    }
}

      // evaluateGrade関数の実行（2種類の成績でテスト）
echo evaluateGrade("B") . "\n";
echo evaluateGrade("E");

?>