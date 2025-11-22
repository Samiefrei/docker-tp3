<?php

$pdo = new PDO("mysql:host=data;dbname=test;charset=utf8", "root", getenv("MYSQL_ROOT_PASSWORD"));

$pdo->exec("INSERT INTO compteur VALUES ()");

$row = $pdo->query("SELECT COUNT(*) AS total FROM compteur")->fetch();

echo "<h1>Total en base : " . $row['total'] . "</h1>";
