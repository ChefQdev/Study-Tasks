<?php 
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'praktika_db';

    $link = mysqli_connect($host, $user, $pass, $name);

if ($_POST) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $salary = $_POST['salary'];

    $sql = "INSERT into users2 (name, age, salary) VALUES ('$name', '$age', '$salary')";

    if ($link->query($sql) === TRUE) {
        echo 'Пользователь успешно добавлен';
        header("location: index10-11.php");
        exit;
    } else {
        echo "Ошибка";
    }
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
    
    <form method="POST"> 
        <br><label>Имя</label>
        <input type="text" name="name" required>
        <br><label>Возраст</label>
        <input type="number" name="age" required>
        <br><label>Зарплата</label>
        <input type="number" name="salary" required>
        <br><input type="submit" value="Добавить">
    </form> 
</body>
</html>