<?php
    //Примеры
    // $query = "SELECT *";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));

    // $query = "SELECT users_.*, cities.*";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));

    // $query = "SELECT users_.name, cities.name";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));

    // $query = "SELECT users_.name, cities.name as city_name";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));

    // $query = "SELECT 
    //     users_.name, cities.name as city_name
    // FROM 
    //     users_
    // LEFT JOIN cities ON cities.id=users_.city_id";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));


    
    //Примеры
    // $query = "SELECT 
    //     users_.name, 
    //     cities.name as city_name,
    //     countries.name as country_name
    // FROM 
    //     users_
    // LEFT JOIN cities ON cities.id=users_.city_id
    // LEFT JOIN countries ON countries.id=cities.country_id";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));
    // for($data = []; $row = mysqli_fetch_assoc($res);var_dump($data[] = $row))



    //Примеры
    // $query = "SELECT 
    //     users_2.name as user_name,
    //     cities_2.name as city_name
    // FROM 
    //     users_2
    // LEFT JOIN users_cities ON users_cities.user_id=users_2.id
    // LEFT JOIN cities_2 ON users_cities.city_id=cities_2.id";
    // $res = mysqli_query($link, $query) or die(mysqli_error($link));
    // for($data = []; $row = mysqli_fetch_assoc($res);debug($data[] = $row))


  
?>