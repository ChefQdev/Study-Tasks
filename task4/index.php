<?php 
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'praktikadb';

    $link = mysqli_connect($host, $user, $pass, $name);
    
    echo '<h1>4 Задание</h1>';
    $sql = "SELECT products.name AS product_name, categories.name AS category_name FROM products JOIN categories ON products.category_id = categories.id"; 
    $result = mysqli_query($link, $sql);
    
    while ($row = $result->fetch_assoc()) {
        echo "Товар: {$row['product_name']} - Категория: {$row['category_name']}<br>";
    }

    
    echo '<h1>6 Задание</h1>';
    $sql = "SELECT p.name AS product_name, s.name AS subcategory_name, c.name AS category_name FROM products1 p JOIN subcategories1 s ON p.subcategory_id = s.id JOIN categories1 c ON s.category_id = c.id";
    $result = mysqli_query($link, $sql);

    while ($row = $result->fetch_assoc()) {
        echo "Товар: {$row['product_name']} - Подкатегория: {$row['subcategory_name']} - Категория: {$row['category_name']}<br>";
    }


    echo '<h1>7 Задание</h1>';
    $sql = "SELECT s.name AS subcategory_name, c.name AS category_name FROM subcategories1 s JOIN categories1 c ON s.category_id = c.id";
    $result = mysqli_query($link, $sql);

    while ($row = $result->fetch_assoc()) {
        echo "Подкатегория: {$row['subcategory_name']} - Категория: {$row['category_name']}<br>";
    }


    echo '<h1>9 Задание</h1>';
    $sql = "SELECT p.name AS product_name, s.name AS subcategory_name, c.name AS category_name FROM products1 p JOIN subcategories1 s ON p.subcategory_id = s.id JOIN categories1 c ON s.category_id = c.id ORDER BY p.name";
    $result = mysqli_query($link, $sql);

    while ($row = $result->fetch_assoc()) {
        echo "Товар: {$row['product_name']} - Категория: {$row['category_name']}<br>";
    }


    echo '<h1>10 Задание</h1>';
    $sql = "SELECT  p.name AS product_name, GROUP_CONCAT(DISTINCT CONCAT(s.name, ' (', c.name, ')') SEPARATOR ', ') AS categories_info FROM products1 p JOIN subcategories1 s ON p.subcategory_id = s.id JOIN categories1 c ON s.category_id = c.id GROUP BY p.id, p.name";
    $result = mysqli_query($link, $sql);

    echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>{$row['product_name']}: {$row['categories_info']}</li>";
        }
    echo "</ul>";


    echo '<h1>12 Задание</h1>';
    $sql = "SELECT child.name AS category_name, parent.name AS parent_name FROM hierarchical_categories child LEFT JOIN hierarchical_categories parent ON child.parent_id = parent.id";
    $result = mysqli_query($link, $sql);

    while ($row = $result->fetch_assoc()) {
        $parent = $row['parent_name'] ?: 'Нет родителя';
        echo "Категория: {$row['category_name']} - Родитель: {$parent}<br>";
    }


    echo '<h1>13 Задание</h1>';
    $sql = "SELECT child.name AS category_name, parent.name AS parent_name, grandparent.name AS grandparent_name FROM hierarchical_categories child LEFT JOIN hierarchical_categories parent ON child.parent_id = parent.id LEFT JOIN hierarchical_categories grandparent ON parent.parent_id = grandparent.id";
    $result = mysqli_query($link, $sql);

    while ($row = $result->fetch_assoc()) {
        $parent = $row['parent_name'] ?: 'Нет';
        $grandparent = $row['grandparent_name'] ?: 'Нет';
        echo "Категория: {$row['category_name']} - Родитель: {$parent} - Дед: {$grandparent}<br>";
    }

    echo '<h1>15 Задание</h1>';
    $sql = "SELECT  u.name AS user_name, father.name AS father_name, mother.name AS mother_name FROM users u LEFT JOIN users father ON u.father_id = father.id LEFT JOIN users mother ON u.mother_id = mother.id";
    $result = mysqli_query($link, $sql);

    echo "<h3>Пользователи с родителями:</h3>";
    while ($row = $result->fetch_assoc()) {
        $father = $row['father_name'] ?: 'Неизвестно';
        $mother = $row['mother_name'] ?: 'Неизвестно';
        echo "Пользователь: {$row['user_name']} - Отец: {$father} - Мать: {$mother}<br>";
    }


?>

