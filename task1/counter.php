<?php  
    if(!isset($_COOKIE['counter'])) {
        setcookie('counter', 1);
        $_COOKIE['counter'] = 1;
    } else {
        setcookie('counter', $_COOKIE['counter'] + 1);
        $_COOKIE['counter'] = $_COOKIE['counter'] + 1;
    } if (isset($_POST['reset'])) {
        setcookie('counter', '', time());
        header('location: counter.php');
    }
    echo 'Вы посетили страницу: '.$_COOKIE['counter'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Счетчик</title>
</head>
<body>
    <form method="POST">
        <button type="submit" name="reset">Сбросить счетчик</button>
    </form>
   
</body>
</html>