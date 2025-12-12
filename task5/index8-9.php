<?php

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $name = 'praktika_db';

    $link = mysqli_connect($host, $user, $pass, $name);

    echo '<h1>8 Задание</h1>';
        if (isset($_GET['show'])) {
            $show = $_GET['show'];
            $query = "SELECT * FROM users2 WHERE id=$show";
            $result = mysqli_query($link, $query);
        }
        if (isset($_GET['show'])) {
        $show = $_GET['show'];
        
                if ($show > 0) {
                $query = "SELECT * FROM users2 WHERE id=$show";
                $result = mysqli_query($link, $query);
                $data = [];
                while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }if ($result) {
                echo '<table>';
                echo '<th>ID</th>';
                echo '<th>Имя</th>';
                echo '<th>Возраст</th>';
                echo '<th>Зарплата</th>';
                echo '</tr>';
                
                foreach ($data as $elem) {
                    echo '<tr>';
                    echo '<td>' . $elem['id'] . '</td>';
                    echo '<td>' . $elem['name'] . '</td>';
                    echo '<td>' . $elem['age'] . '</td>';
                    echo '<td>' . $elem['salary'] . '</td>';
                    echo '</tr>';
                }
                echo '</table>';

            }
        }
    }  else {
        echo "Для просмотра пользователя укажите его id наберите ?show=id в адресной строке";                                                             
    }
    echo '<h1>9 Задание</h1>';
     $query = "SELECT * FROM users2";
        $result = mysqli_query($link, $query);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        
        foreach ($data as $elem) {
            $id = $elem["id"];
            $res = "<a href='http://localhost/task5/index8-9.php/?show=$id'>";
            $res .= $elem['name'];
            $res .= '</a> ';
            echo $res;
        }
    
