<?php
//5 задание
    setcookie('month', time() + 3600 * 24 * 30);
    setcookie('year', time() + 3600 * 24 * 30 * 365);
    setcookie('10years', time() + 3600 * 24 * 30 * 365 * 10 );
var_dump($_COOKIE['month']);
var_dump($_COOKIE['year']);
var_dump($_COOKIE['10years']);

