<?php
echo '<h2>Задание 1</h2>';
echo 'Время в формате mktime: ' . time();

echo '<h2>Задание 2</h2>';
echo 'Время в формате mktime за 1 марта 2025 года: ' . mktime(0, 0, 0, 3, 1, 2025);

echo '<h2>Задание 3</h2>';
echo 'Время в формате mktime за 31 декабря 2025 года: ' . mktime(0, 0, 0, 12, 31, 2025);

echo '<h2>Задание 4</h2>';
    $currentTime = mktime(13, 12, 59, 3, 15, 2000);
    $CT = time();

    echo 'Кол-во секунд с 15 марта 2000 по н.в.' . $currentTime - $CT;

echo '<h2>Задание 5</h2>';
$currentTime = time();

$targetTime = mktime(7, 23, 48);

$difference = $currentTime - $targetTime;

echo "Целых прошедших часов: " . floor($difference / 3600);


echo '<h2>Задание 6</h2>';
echo 'Текущий год: ' . date('Y') . '<br>';
echo 'Текущий месяц: ' . date('m') . '<br>';
echo 'Текущий день: ' . date('j') . '<br>';
echo 'Текущий час: ' . date('H') . '<br>';
echo 'Текущая минута: ' . date('i') . '<br>';
echo 'Текущая секунда: ' . date('s') . '<br>';

echo '<h2>Задание 7</h2>';
echo 'Текущая дата-время: ' . date('d-m-Y');

echo '<h2>Задание 8</h2>';
echo 'Текущая дата-время: ' . date('d-m-Y H:i:s');

echo '<h2>Задание 9</h2>';
echo '12 февраля 2025 года: ' . date('d.m.Y', mktime(0,0,0,2, 12, 2025));

echo '<h2>Задание 10</h2>';
$daysOfWeek = [
    'Понедельник',
    'Вторник',
    'Среда',
    'Четверг',
    'Пятница',
    'Суббота',
    'Воскресенье',
];

$dayNumber = date('N');

echo 'Сегодня: ' . $daysOfWeek[$dayNumber - 1];

echo '<h2>Задание 11</h2>';
$monthsOfYear = [
    'Январь',
    'Февраль',
    'Март',
    'Апрель',
    'Май',
    'Июнь',
    'Июль',
    'Август',
    'Сентябрь',
    'Октябрь',
    'Ноябрь',
    'Декабрь',
];

$monthNumber = date('m');

echo 'Текущий месяц: ' . $monthsOfYear[$monthNumber - 1];


echo '<h2>Задание 12</h2>';
$numberDayofMonth = date('t');

echo "Количество дней в текущем месяце: {$numberDayofMonth}";

echo '<h2>Задание 13</h2>';
$countOfSeconds = strtotime('2025-12-31');

echo date('Y-m-d',  $countOfSeconds);

echo '<h2>Задание 14</h2>';
$nextMonday = strtotime('next monday');

echo 'Следующий понедельник в ' . date('m.d.Y', $nextMonday);

echo '<h2>Задание 15</h2>';
$firstDayOfNextMonth = strtotime('first day of next month');

echo 'Дата первого числа следующего месяца: ' . date('m.d.Y', $firstDayOfNextMonth);

echo '<h2>Задание 16</h2>';
$date = '2023-12-25';

$dayOfWeekNumber = date('N', strtotime($date));

$daysOfWeek = [
    1 => 'Понедельник',
    2 => 'Вторник',
    3 => 'Среда',
    4 => 'Четверг',
    5 => 'Пятница',
    6 => 'Суббота',
    7 => 'Воскресенье',
];

echo 'В указанную дату день недели был: ' . $daysOfWeek[$dayOfWeekNumber];

echo '<h2>Задание 17</h2>';
date_default_timezone_set('Europe/Moscow');
echo date_default_timezone_get();
echo '<br>' . date('H:i:s');

echo '<h2>Задание 18</h2>';
echo date_default_timezone_get();
echo '<br>' . date('H:i:s');

echo '<h2>Задание 19</h2>';
date_default_timezone_set('Asia/Yekaterinburg');
echo date_default_timezone_get();
echo '<br>' . date('H:i:s');

echo '<h2>Задание 20</h2>';
$date = date_create('2025-12-31');

date_modify($date, '2 day');
echo date_format($date, 'd.m.Y');








