<?php

$host = 'localhost';
$db = 'praktika_db';
$user = 'root';
$pass = '';
$charset = 'utf8';

$link = "mysql:host=$host; dbname=$db; charset=$charset";

$opt = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($link, $user, $pass, $opt);
    echo 'DB is connected';
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

echo '<pre>';
echo '<h1> Задание 3 </h1>';
$res = $pdo->query('SELECT salary FROM users1');

while ($row = $res->fetch()) {
    echo '<p>' . $row['salary'] . '</p>';
}


echo '<h1> Задание 4 </h1>';

$res = $pdo->query('SELECT name, age FROM users1');

while ($row = $res->fetch()) {
    echo '<p>' . $row['name'] .': ' . $row['age'] . ' years' . '</p>';
}


echo '<h1> Задание 5 </h1>';
$min = 1;
$max = 5;

$sql = "SELECT * FROM users1 WHERE id > ? and id < ?";
$res = $pdo->prepare($sql);
$res->execute([$min, $max]);

while ($row = $res->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 6 </h1>';

$age = 30;
$salary = 1000;

$sql = "SELECT * FROM users1 WHERE age = ? and salary = ?";
$res = $pdo->prepare($sql);
$res->execute([$age, $salary]);

while ($row = $res->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 7 </h1>';

$name = 'name1';
$years = 25;

$sql = "SELECT * FROM users1 WHERE name = ? or age = ?";
$result = $pdo->prepare($sql);
$result->execute([$name, $years]);

while ($row = $result->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 8 </h1>';

$name1 = 'name1';
$name2 = 'name2';

$sql = "SELECT * FROM users1 WHERE name = ? or name = ?";
$result = $pdo->prepare($sql);
$result->execute([$name1, $name2]);

while ($row = $result->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 9 </h1>';

$age1 = '21';
$age2 = '22';

$sql = "SELECT * FROM users1 WHERE age = ? or age = ?";
$result = $pdo->prepare($sql);
$result->execute([$age1, $age2]);

while ($row = $result->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 12 </h1>';

$sql = "SELECT age FROM users1";
$result = $pdo->prepare($sql);
$result->execute();

while ($row = $result->fetchColumn()) {
    var_dump($row);
}


echo '<h1> Задание 13 </h1>';

$sql = "SELECT * FROM users1";
$result = $pdo->prepare($sql);
$result->execute();

while ($row = $result->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 14 </h1>';

$sql = "SELECT name FROM users1";
$result = $pdo->prepare($sql);
$result->execute();

while ($row = $result->fetchColumn()) {
    var_dump($row);
}


echo '<h1> Задание 15 </h1>';

$res = $pdo->query('SELECT name, age FROM users1');
$row = $res->fetchAll(PDO::FETCH_UNIQUE);
var_dump($row);



echo '<h1> Задание 16 </h1>';

$ages = [
   1 => 25,
   2 => 24,
   3 => 23,
   4 => 22,
   5 => 21,
];

$res = $pdo->prepare('UPDATE users1 SET age=? WHERE id=?');

foreach ($ages as $id => $age) {
    $res->execute([$age, $id]);
}


echo '<h1> Задание 17 </h1>';

$sql = "SELECT * FROM users1 WHERE salary = 500";
$result = $pdo->prepare($sql);
$result->execute();

while ($row = $result->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 18 </h1>';

$sql = "SELECT * FROM users1 WHERE salary >= 900 and age < 35";
$result = $pdo->prepare($sql);
$result->execute();

while ($row = $result->fetch()) {
    var_dump($row);
}


echo '<h1> Задание 19 </h1>';

$start = 2;
$count = 2;

$res = $pdo->prepare('SELECT * FROM users1 LIMIT ?, ?');
$res->bindValue(1, $start, PDO::PARAM_INT);
$res->bindValue(2, $count, PDO::PARAM_INT);

$res->execute();
$row = $res->fetchAll();
var_dump($row);




echo '</pre>';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="GET">
        <input type="text" name="test">
    </form>
</body>
</html>