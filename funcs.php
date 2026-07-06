<?php

// さくらDBに接続する関数
function db_connect(){
    try {
        $env = parse_ini_file(__DIR__ . '/.env');
        $host = $env['DB_HOST'];
        $dbname = $env['DB_NAME'];
        $user = $env['DB_USER'];
        $password = $env['DB_PASS'];

        $db = "mysql:dbname={$dbname};charset=utf8mb4;host={$host}";
        $pdo = new PDO($db, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "接続成功！";
        return $pdo;
    } catch (PDOException $e) {  
        exit('DB接続エラー：' . $e->getMessage());
    }
}

// ローカルDB(XAMMP)に接続する関数
function local_db_connect(){
    try {
        $db = 'mysql:dbname=gs_kadai_coffee;charset=utf8;host=localhost';
        $pdo = new PDO($db, 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    } catch (PDOException $e) {
        exit('DB接続エラー：' . $e->getMessage());
    }
}


// XXS対策
function h($value){
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}


// 入力値を$_POST で受け取る＆綺麗にする関数
function set_coffee_data() {
    return [
        'id' => $_POST['id'] ?? '',
        'shop' => preg_replace('/^[\s\p{Z}]+|[\s\p{Z}]+$/u', '', $_POST['shop'] ?? ''),
        'date' => trim($_POST['date'] ?? ''),
        'origin' => $_POST['origin'] ?? '',
        'brew' => $_POST['brew'] ?? '',
        'price' => trim($_POST['price'] ?? ''),
        'note' => $_POST['note'] ?? '',
        'overall' => $_POST['overall'] ?? '',
    ];
}