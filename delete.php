<?php

// DB接続
require_once('funcs.php');
$pdo = local_db_connect();

// POSTデータ取得
$data = set_coffee_data();
$id = $data['id'];

// UPDATE文を準備
$stmt = $pdo->prepare('DELETE FROM coffee_logs WHERE id=:id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

// 実行：T/Fが返る
$status = $stmt->execute();

// 実行後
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