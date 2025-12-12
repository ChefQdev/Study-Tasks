<?php

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "kp_db";

$link = new mysqli($db_host, $db_user, $db_pass, $db_name);


echo "<h1>Задание 2<h1>";

// $query = "SELECT * FROM users --комментарий";
// $res = mysqli_query($link, $query);

// $query = "SELECT * FROM users /*
// комментарий
// */";
// $res = mysqli_query($link, $query);


echo "<h1>Задание 3<h1>";

$login = $_POST['login'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE login = '$login' AND password = '$password'";
$res = mysqli_query($link,$query);
$user = mysqli_fetch_assoc($res);

if (!empty($user)) {
    echo "Прошел авторизацию";
} else {
    echo "Неверно введен логин или пароль";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Форма для постов</h2>
    <form action="" method="POST">
        <input name="title">
        <textarea name="text"></textarea>
        <input type="submit">
    </form>
    <h2>Форма для авторизации</h2>
    <form method="POST">
        <input name='login'>
        <input name='password' type="password">
        <input type="submit">
    </form>
    
</body>
</html>