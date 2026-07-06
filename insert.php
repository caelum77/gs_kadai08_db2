<?php

// index.php の入力値を $_POST で受け取る
$shop = preg_replace('/^[\s\p{Z}]+|[\s\p{Z}]+$/u', '', $_POST['shop'] ?? '');
$date = trim($_POST['date'] ?? '');
$origin = $_POST['origin'] ?? '';
$brew = $_POST['brew'] ?? '';
$price = trim($_POST['price'] ?? '');
$note = $_POST['note'] ?? '';
$overall = $_POST['overall'] ?? '';

if ($shop === '' || !in_array($overall, ['1', '2', '3', '4', '5'], true)) {
    header('Location: index.php?error=required');
    exit;
}

if ($date === '') {
    $date = null;
} elseif (
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
    || !checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4))
) {
    header('Location: index.php?error=invalid_date');
    exit;
}

//DB接続
require_once('funcs.php');
$pdo = local_db_connect();


$stmt = $pdo->prepare("
    INSERT INTO coffee_logs (shop, date, origin, brew, price, note, overall)
    VALUES (:shop, :date, :origin, :brew, :price, :note, :overall)
");

$stmt->bindValue(':shop', $shop, PDO::PARAM_STR);
if ($date === null) {
    $stmt->bindValue(':date', null, PDO::PARAM_NULL);
} else {
    $stmt->bindValue(':date', $date, PDO::PARAM_STR);
}
$stmt->bindValue(':origin', $origin, PDO::PARAM_STR);
$stmt->bindValue(':brew', $brew, PDO::PARAM_STR);
if ($price === '') {
    $stmt->bindValue(':price', null, PDO::PARAM_NULL);
} else {
    $stmt->bindValue(':price', (int) $price, PDO::PARAM_INT);
}
$stmt->bindValue(':note', $note, PDO::PARAM_STR);
$stmt->bindValue(':overall', $overall, PDO::PARAM_INT);


// 実行：T/Fが返る
$status = $stmt->execute();

// データ登録処理後
if($status === false){
  //SQL実行時にエラーがある場合（エラーオブジェクト取得して表示）
  $error = $stmt->errorInfo();
  exit('ErrorMessage:'.$error[2]);
}else{
  //エラーがなく正常に進んだら、index.phpへリダイレクト
  header("Location: index.php");
  exit();
}

?>
