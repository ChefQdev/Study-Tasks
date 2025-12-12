<?php
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'praktika_db';

    $link = mysqli_connect($host, $user, $pass, $name);

    $id = null;

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        $result = $link->query("SELECT * FROM users2 WHERE id = $id");
        if ($result) {
            $user = $result->fetch_assoc();
        }
    }

    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $age = $_POST['age'];
        $salary = $_POST['salary'];

        $sql = "UPDATE users2 SET name='$name', age='$age', salary='$salary' WHERE id = $id";
        $link->query($sql);
        
        header('Location: index12.php?id=' . $id);
        exit;
    }

    echo "<h2>Список пользователей:</h2>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

    $result = $link->query("SELECT * FROM users2");
    
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['age'] . "</td>";
            echo "<td>" . $row['salary'] . "</td>";
            echo "<td><a href='index12.php?id=" . $row['id'] . "'>Редактировать</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>

    <h2>Редактировать пользователя</h2>
    
    <form method="POST"> 
        <?php if (isset($user) && $user): ?>
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <?php endif; ?>
        
        <label for="name">Имя:</label><br>
        <input id="name" type="text" name="name" value="<?= isset($user['name']) ? $user['name'] : '' ?>" required>
        <br><br>
        
        <label>Возраст:</label><br>
        <input type="number" name="age" value="<?= isset($user['age']) ? $user['age'] : '' ?>" required>
        <br><br>
        
        <label>Зарплата:</label><br>
        <input type="number" name="salary" value="<?= isset($user['salary']) ? $user['salary'] : '' ?>" required>
        <br><br>
        
        <input type="submit" value="Сохранить">
    </form> 
</body>
</html>