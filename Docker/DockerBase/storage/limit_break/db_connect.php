<?php

$dsn = 'mysql:host=mysql;dbname=game_db;charset=utf8mb4';
$user = 'root';
$password = 'p@ssword';

try {
    $pdo = new PDO($dsn, $user, $password);
    echo 'データベース接続成功！';
} catch (PDOException $e) {
    echo '接続失敗：' . $e->getMessage();
}

?><?php
