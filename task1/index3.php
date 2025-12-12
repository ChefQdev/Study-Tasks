<?php

// 3 задание
    if(!isset($_COOKIE['counter'])) {
        setcookie('counter', 1);
        $_COOKIE['counter'] = 1;
    } else {
        setcookie('counter', $_COOKIE['counter'] + 1);
        $_COOKIE['counter'] = $_COOKIE['counter'] + 1;
    }

    echo $_COOKIE['counter'];