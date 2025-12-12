<!-- 1 задание -->
<?php 
    // echo $_COOKIE['test']; 

    // setcookie('str', 'eee');
    // var_dump($_COOKIE['str']); 

//7 задание
setcookie('test' ,  time() + 3600);
var_dump($_COOKIE['test']);


