<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$db_host = 'localhost';
$db_name = 'kp_pr';
$db_user = 'root';
$db_password = ''; 

$pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_password);

if (isset($_POST['update'])) {
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    
    $stmt = $pdo->prepare("UPDATE users SET first_name = ?, middle_name = ?, last_name = ? WHERE id = ?");
    $stmt->execute([$first_name, $middle_name, $last_name, $_SESSION['user_id']]);
    
    $message = "Данные успешно обновлены!";
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$age = '';
if (!empty($user_data['birthday'])) {
    $birthday = DateTime::createFromFormat('Y-m-d', $user_data['birthday']);
    $today = new DateTime();
    $age = $today->diff($birthday)->y;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
</head>
<body>
    <h1>Профиль пользователя</h1>
    
    <?php if (isset($message)): ?>
        <div><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <p><strong>Логин:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p>
        
        <p><strong>Имя:</strong> <input type="text" name="first_name" value="<?php echo htmlspecialchars($user_data['first_name']); ?>"></p>
        <p><strong>Отчество:</strong> <input type="text" name="middle_name" value="<?php echo htmlspecialchars($user_data['middle_name']); ?>"></p>
        <p><strong>Фамилия:</strong> <input type="text" name="last_name" value="<?php echo htmlspecialchars($user_data['last_name']); ?>"></p>
        
        <p><strong>Возраст:</strong> <?php echo $age; ?> лет</p>
        <p><strong>Страна:</strong> <?php echo htmlspecialchars($user_data['country']); ?></p>
        
        <button type="submit" name="update">Сохранить</button>
    </form>
    
    <a href="index.php">На главную</a>
</body>
</html>