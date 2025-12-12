<?php
session_start();

$db_host = 'localhost';
$db_name = 'kp_pr';
$db_user = 'root';
$db_password = ''; 

$pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_password);

$stmt = $pdo->query("SELECT id, username FROM users");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
</head>
<body>
    <h1>Список пользователей</h1>
    <?php foreach ($users as $user): ?>
        <p><a href="profile.php?id=<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></a></p>
    <?php endforeach; ?>
    <a href="index.php">На главную</a>
</body>
</html>