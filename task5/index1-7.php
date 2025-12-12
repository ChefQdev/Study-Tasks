<?php

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'praktika_db';

    $link = mysqli_connect($host, $user, $pass, $name);

    echo '<h1>1 Задание</h1>';
    $sql = "SELECT * FROM users2";
    $result = mysqli_query($link, $sql);
    var_dump($result);

    $query = "SELECT * FROM users2";
    $result = mysqli_query($link, $query);
    for ($data = []; $row = mysqli_fetch_assoc($result); $data[] = $row);
    
    $result = '';
    foreach ($data as $elem) {
        $result .= '<div>';
            $result .= '<h2>' . $elem['name'] . '</h2>';
            $result .= $elem['age'].(" years, ");
            $result .= '<b>'. $elem['salary'].("$") . '</b>';
        $result .= '</div>';
    }
    echo $result;

    $result = '';

    echo '<h1>2 Задание</h1>';
    $result .= '<table>';
            $result .= '<tr>';
                $result .= '<th>  id </th>';
                $result .= '<th>  name </th>';
                $result .= '<th>  age </th>';
                $result .= '<th>  salary </th>';
            $result .= '</tr>'; 
    $result .= '</table>';

echo '<h1>3 Задание</h1>';
    if (isset($_GET['del'])) {
        $del = $_GET['del'];
        $query = "DELETE FROM users2 WHERE id=$del";
        $result = mysqli_query($link, $query);
    }

    echo '<h1>4 Задание</h1>';
    if (isset($_GET['del'])) {
        $del = $_GET['del'];
        
        if ($del > 0) {
            $query = "DELETE FROM users2 WHERE id=$del";
            $result = mysqli_query($link, $query);
            
            if ($result) {
                echo "Пользователь с ID $del успешно удален!";
            }
        }
    }  else {
        echo "Для удаления пользователя укажите его id ?del=id в адресной строке";                                                             
    }

    echo '<h1>5 Задание</h1>';
        if (isset($_GET['del'])) {
        $del = $_GET['del'];
        
        if ($del > 0) {
            $delete_id = "DELETE FROM users2 WHERE id=$del";
            $result_delete = mysqli_query($link, $delete_id);
            
            if ($delete_id) {   
                echo "Пользователь с ID $delete_id успешно удален!";
            }
        }
    }

    echo '<h1>6 Задание</h1>';
    foreach ($data as $elem) {
        $id = $elem["id"];
        $res = "<a href='http://localhost/task5/index1-7.php?del=$id'>";
        $res .= $elem['name'];
        $res .= '</a><br>';
        echo $res;
    }
    echo '<h1>7 Задание</h1>';

foreach ($data as $elem) {
        $result .= '<table>';   
            $result .= '<tr>';
            $result .= '</tr>'; 
            $result .= '<tr>';
                $result .= '<td>' . $elem['id'] . '</td>';
                $result .= '<td>' . $elem['name'] . '</td>';
                $result .= '<td>' . $elem['age'] . '</td>';
                $result .= '<td>' . $elem['salary'] . '</td>';
            $result .= '</tr>';
        $result .= '</table>';
    }
    echo $result;