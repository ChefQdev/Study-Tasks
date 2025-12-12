
<?php
    echo '<p>Задание 1-2</p>';
    $host = 'localhost'; // Имя хоста
    $user = 'root'; // имя пользователя
    $pass = ''; // пароль
    $name = 'kp_db'; // имя базы данных
?>
<?php
    $link = mysqli_connect($host, $user, $pass, $name);
    echo "<pre>";
    $res = mysqli_query($link, 'SELECT * FROM users');
    var_dump($res);

    $query = 'SELECT * FROM users';
    $res = mysqli_query($link, $query);
    var_dump($res);

    echo '<p>Задание 3</p>';
    $query = 'SELECT * FROM users';
    $res = mysqli_query($link, $query) or die(mysqli_error($link));
    var_dump($res);

    $row = mysqli_fetch_assoc($res);
    var_dump($row);

    $row1 = mysqli_fetch_assoc($res);
    var_dump($row1); // работник номер 1
    $data[] = ($row1);

    $row2 = mysqli_fetch_assoc($res);
    var_dump($row2); // работник номер 2
    $data[] = ($row2);

    $row3 = mysqli_fetch_assoc($res);
    var_dump($row3); // работник номер 3
    $data[] = ($row3);

    $row4 = mysqli_fetch_assoc($res);
    var_dump($row4); // работник номер 4
    $data[] = ($row4);

    $row5 = mysqli_fetch_assoc($res);
    var_dump($row5); // работник номер 5
    $data[] = ($row5);

    $row6 = mysqli_fetch_assoc($res);
    var_dump($row6); // работник номер 6
    $data[] = ($row6);

    $row7 = mysqli_fetch_assoc($res);
    var_dump($row7); // выведет NULL - работники кончились
    $data[] = ($row7);

    echo "</pre>";

    echo '<p>Задание 4</p>';
var_dump($data);


    echo '<p>Задание 5</p>';
        $res5 = mysqli_query($link, $query) or die(mysqli_error($link));
         var_dump($res5);

     for ($data = []; $row = mysqli_fetch_assoc($res5); 
     $data[] = $row);

     var_dump($data); // здесь будет массив с результатами

    echo '<p>Задание 6</p>';
        $res6 = mysqli_query($link, $query) or die(mysqli_error($link));
        
        for ($workers = []; $row = mysqli_fetch_assoc($res6);
        $workers[] = $row);
        var_dump($workers);


    echo '<p>Задание 7</p>';
    $res7 = mysqli_query($link, $query) or die(mysqli_error($link));

    for ($data = []; $row = mysqli_fetch_assoc($res7); 
    $data[] = $row);
    var_dump($data[0]['name']);
    

    echo '<p>Задание 8</p>';
    $res8 = mysqli_query($link, $query);

    for ($data = []; $row = mysqli_fetch_assoc($res8); 
    $data[] = $row);
    var_dump($data[1]['name']);
    var_dump($data[1]['age']);


    echo '<p>Задание 9</p>';
    $res9 = mysqli_query($link, $query);

    for ($data = []; $row = mysqli_fetch_assoc($res9); 
    $data[] = $row);
    var_dump($data[2]);

    echo '<pre>';
    echo '<p>Задание 10</p>';
    $query10 = 'SELECT * FROM users WHERE id = 3';
    $result10 = mysqli_query($link, $query10);
    $data10 = mysqli_fetch_assoc($result10);
    var_dump($data10);


    echo '<p>Задание 11</p>';
    $query11 = 'SELECT * FROM users WHERE salary = 900';
    $result11 = mysqli_query($link, $query11);
    $data11 = mysqli_fetch_assoc($result11);
    var_dump($data11);

    echo '<p>Задание 12</p>';
    $query12 = "SELECT * FROM users WHERE age = 23";
    $result12 = mysqli_query($link, $query12);
    $data12 = mysqli_fetch_assoc($result12);
    var_dump($data12);

    echo '<p>Задание 13</p>';
    $query13 = "SELECT * FROM users WHERE salary > 400";
    $result13 = mysqli_query($link, $query13);
    $data13 = [];
    while ($row = mysqli_fetch_assoc($result13)) {
        $data13[] = $row;
    }
    var_dump($data13);

    echo '<p>Задание 14</p>';
    $query14 = "SELECT * FROM users WHERE salary >= 500";
    $result14 = mysqli_query($link, $query14);
    $data14 = [];
    while ($row = mysqli_fetch_assoc($result14)) {
        $data14[] = $row;
    }
    var_dump($data14);

    echo '<p>Задание 15</p>';
    $query15 = "SELECT * FROM users WHERE salary != 500";
    $result15 = mysqli_query($link, $query15);
    $data15 = [];
    while ($row = mysqli_fetch_assoc($result15)) {
        $data15[] = $row;
    }
    var_dump($data15);

    echo '<p>Задание 16</p>';
    $query16 = "SELECT * FROM users WHERE salary <= 500";
    $result16 = mysqli_query($link, $query16);
    $data16 = [];
    while ($row = mysqli_fetch_assoc($result16)) {
        $data16[] = $row;
    }
    var_dump($data16);

    echo '<p>Задание 17</p>';
    $query17 = "SELECT * FROM users WHERE age > 25 and age <= 28";
    $result17 = mysqli_query($link, $query17);
    $data17 = [];
    while ($row = mysqli_fetch_assoc($result17)) {
        $data17[] = $row;
    }
    var_dump($data17);

    echo '<p>Задание 18</p>';
    $query18 = "SELECT * FROM users WHERE name = 'user1'";
    $result18 = mysqli_query($link, $query18);
    $data18 = mysqli_fetch_assoc($result18);
    var_dump($data18);


    echo '<p>Задание 19</p>';
    $query19 = "SELECT * FROM users WHERE name = 'user1' OR name = 'user2'";
    $result19 = mysqli_query($link, $query19);
    $data19 = [];
    while ($row = mysqli_fetch_assoc($result19)) {
        $data19[] = $row;
    }
    var_dump($data19);

    echo '<p>Задание 20</p>';
    $query20 = "SELECT * FROM users WHERE name != 'user3'";
    $result20 = mysqli_query($link, $query20);
    $data20 = [];
    while ($row = mysqli_fetch_assoc($result20)) {
        $data20[] = $row;
    }
    var_dump($data20);

    echo '<p>Задание 21</p>';
    $query21 = "SELECT * FROM users WHERE age = 27 OR salary = 1000";
    $result21 = mysqli_query($link, $query21);
    $data21 = [];
    while ($row = mysqli_fetch_assoc($result21)) {
        $data21[] = $row;
    }
    var_dump($data21);

    echo '<p>Задание 22</p>';
    $query22 = "SELECT * FROM users WHERE age = 27 OR salary != 400";
    $result22 = mysqli_query($link, $query22);
    $data22 = [];
    while ($row = mysqli_fetch_assoc($result22)) {
        $data22[] = $row;
    }
    var_dump($data22);

    echo '<p>Задание 23</p>';
    $query23 = "SELECT * FROM users WHERE (age >= 23 AND age < 27) OR salary = 1000";
    $result23 = mysqli_query($link, $query23);
    $data23 = [];
    while ($row = mysqli_fetch_assoc($result23)) {
        $data23[] = $row;
    }
    var_dump($data23);

    echo '<p>Задание 24</p>';
    $query24 = "SELECT * FROM users WHERE (age > 23 AND age < 27) OR (salary > 400 AND salary < 1000)";
    $result24 = mysqli_query($link, $query24);
    $data24 = [];
    while ($row = mysqli_fetch_assoc($result24)) {
        $data24[] = $row;
    }
    var_dump($data24);

    echo '<p>Задание 25</p>';
    $query25 = "SELECT name, age, salary FROM users";
    $result25 = mysqli_query($link, $query25);
    $data25 = [];
    while ($row = mysqli_fetch_assoc($result25)) {
        $data25[] = $row;
    }
    var_dump($data25);

    echo '<p>Задание 26</p>';
    $query26 = "SELECT name FROM users";
    $result26 = mysqli_query($link, $query26);
    $data26 = [];
    while ($row = mysqli_fetch_assoc($result26)) {
        $data26[] = $row;
    }
    var_dump($data26);

    echo '<p>Задание 27</p>';
    // $query27 = "INSERT INTO users (name, age, salary) VALUES ('user7', 26, 300)";


    echo '<p>Задание 28</p>';
    // $query28 = "INSERT INTO users (name, age, salary) VALUES ('xxxx', 0, 0)";


    echo '<p>Задание 29</p>';
    // $query29 = "UPDATE users SET age = 35 WHERE id = 4";


    echo '<p>Задание 30</p>';
    // $query30 = "UPDATE users SET salary = 700 WHERE salary = 500";


    echo '<p>Задание 31</p>';
    // $query31 = "UPDATE users SET age = 23 WHERE id > 2";


    echo '<p>Задание 32</p>';
    // $query32 = "DELETE FROM users WHERE id = 7";


    echo '<p>Задание 33</p>';
    // $query33 = "DELETE FROM users WHERE age = 23";


    echo '<p>Задание 34</p>';
    // $query34 = "DELETE FROM users";


    echo '<p>Задание 35</p>';
    $query35 = "SELECT * FROM users ORDER BY salary";
    $result35 = mysqli_query($link, $query35);
    $data35 = [];
    while ($row = mysqli_fetch_assoc($result35)) {
        $data35[] = $row;
    }
    var_dump($data35);

    echo '<p>Задание 36</p>';
    $query36 = "SELECT * FROM users ORDER BY salary DESC";
    $result36 = mysqli_query($link, $query36);
    $data36 = [];
    while ($row = mysqli_fetch_assoc($result36)) {
        $data36[] = $row;
    }
    var_dump($data36);

    echo '<p>Задание 37</p>';
    $query37 = "SELECT * FROM users ORDER BY name";
    $result37 = mysqli_query($link, $query37);
    $data37 = [];
    while ($row = mysqli_fetch_assoc($result37)) {
        $data37[] = $row;
    }
    var_dump($data37);

    echo '<p>Задание 38</p>';
    $query38 = "SELECT * FROM users WHERE salary = 500 ORDER BY age";
    $result38 = mysqli_query($link, $query38);
    $data38 = [];
    while ($row = mysqli_fetch_assoc($result38)) {
        $data38[] = $row;
    }
    var_dump($data38);

    echo '<p>Задание 39</p>';
    $query39 = "SELECT * FROM users ORDER BY salary, age";
    $result39 = mysqli_query($link, $query39);
    $data39 = [];
    while ($row = mysqli_fetch_assoc($result39)) {
        $data39[] = $row;
    }
    var_dump($data39);

    echo '<p>Задание 40</p>';
    $query40 = "SELECT * FROM users WHERE id < 5";
    $result40 = mysqli_query($link, $query40);
    $data40 = [];
    while ($row = mysqli_fetch_assoc($result40)) {
        $data40[] = $row;
    }
    var_dump($data40);

    echo '<p>Задание 41</p>';
    $query41 = "SELECT * FROM users WHERE id > 1 LIMIT 3";
    $result41 = mysqli_query($link, $query41);
    $data41 = [];
    while ($row = mysqli_fetch_assoc($result41)) {
        $data41[] = $row;
    }
    var_dump($data41);

    echo '<p>Задание 42</p>';
    $query42 = "SELECT * FROM users ORDER BY salary LIMIT 3";
    $result42 = mysqli_query($link, $query42);
    $data42 = [];
    while ($row = mysqli_fetch_assoc($result42)) {
        $data42[] = $row;
    }
    var_dump($data42);

    echo '<p>Задание 43</p>';
    $query43 = "SELECT * FROM users ORDER BY salary DESC LIMIT 3";
    $result43 = mysqli_query($link, $query43);
    $data43 = [];
    while ($row = mysqli_fetch_assoc($result43)) {
        $data43[] = $row;
    }
    var_dump($data43);

    echo '<p>Задание 44</p>';
    $query44 = "SELECT COUNT(*) as count FROM users WHERE salary = 300";
    $result44 = mysqli_query($link, $query44);
    $data44 = [];
    while ($row = mysqli_fetch_assoc($result44)) {
        $data44[] = $row;
    }
    var_dump($data44);

    echo '<p>Задание 45</p>';
    $query45 = "SELECT COUNT(*) as count FROM users WHERE salary = 300 OR age = 23";
    $result45 = mysqli_query($link, $query45);
    $data45 = [];
    while ($row = mysqli_fetch_assoc($result45)) {
        $data45[] = $row;
    }
    var_dump($data45);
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
     <style>
         p {
             color: red;
         }
     </style>
</body>
</html>