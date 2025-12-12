<?php
// 4 задание
    if (!isset($_COOKIE['first_visit'])) {
        $firstVisit = time();
        setcookie('first_visit', $firstVisit, time() + 3600);
        $_COOKIE['first_visit'] = $firstVisit;
    }else if (isset($_COOKIE['first_visit'])) {
        $firstVisitTime = $_COOKIE['first_visit'];
        $Time = time();
        $timePassed = $Time - $firstVisitTime;
        
        echo "С момента первого захода прошло: " . $timePassed . " секунд";  
    }