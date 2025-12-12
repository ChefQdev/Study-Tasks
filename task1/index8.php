    
    <?php 
        error_reporting(0);
        if (isset($_POST['save']) && (!empty($_POST['name']))) {
            setcookie('name', $_POST['name'], time() + 3600 * 24);
            header('location: index8.php');
        }   else {
                if (isset($_POST['exit'])) {
                setcookie('name','', time());
                header('location: index8.php');
                echo 'Вы вышли';
            }
        }
        echo 'Ваше имя: '.$_COOKIE['name'];

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST">
        <input type="text" name="name" placeholder="Имя" required></input>
        <button type="submit" name="save">Сохранить</button>
    </form>

    <form method="POST">
        <button type="submit" name="exit" id="exit">Выход</button>
    </form>

</body>
</html>