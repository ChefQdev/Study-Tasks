<?php
session_start();

$db_host = 'localhost';
$db_name = 'kp_pr';
$db_user = 'root';
$db_password = ''; 

$pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$errors = [];
$field_errors = [];

if (isset($_POST['reg'])) {
    $user = trim($_POST['username']);
    $pass_input = $_POST['password'];
    $email = trim($_POST['email']);
    $born_date = $_POST['born_date'];
    $country = $_POST['country'];
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    
    if (empty($user)) {
        $field_errors['username'] = "Логин не может быть пустым";
    } elseif (strlen($user) < 4 || strlen($user) > 10) {
        $field_errors['username'] = "Логин должен быть от 4 до 10 символов";
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $user)) {
        $field_errors['username'] = "Логин может содержать только латинские буквы и цифры";
    }
    
    if (empty($pass_input)) {
        $field_errors['password'] = "Пароль не может быть пустым";
    } elseif (strlen($pass_input) < 6 || strlen($pass_input) > 12) {
        $field_errors['password'] = "Пароль должен быть от 6 до 12 символов";
    }
    
    if (!empty($born_date)) {
        $date_parts = explode('.', $born_date);
        if (count($date_parts) === 3) {
            $day = $date_parts[0];
            $month = $date_parts[1];
            $year = $date_parts[2];
            if (!checkdate($month, $day, $year)) {
                $field_errors['born_date'] = "Некорректная дата рождения";
            }
        } else {
            $field_errors['born_date'] = "Дата должна быть в формате дд.мм.гггг";
        }
    }
    
    if (empty($field_errors['username'])) {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$user]);
        
        if ($check->rowCount() > 0) {
            $field_errors['username'] = "Этот логин уже занят";
        }
    }
    
    if (empty($field_errors)) {
        $salt = bin2hex(random_bytes(16));
        $hashed_password = password_hash($pass_input . $salt, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, password, salt, email, birthday, country, first_name, middle_name, last_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user, $hashed_password, $salt, $email, $born_date, $country, $first_name, $middle_name, $last_name]);
        
        $user_id = $pdo->lastInsertId();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $user;
        
        $message = "Вы успешно зарегистрировались и авторизованы!";
    }
}

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass_input = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $user_data = $stmt->fetch();

    if ($user_data) { 
        $hashed_password = $user_data['password'];
        $salt = $user_data['salt'];
        
        if (password_verify($pass_input . $salt, $hashed_password)) {
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['username'] = $user_data['username'];
            $message = "Вы успешно авторизованы!";
        } else {
            $message = "Неверный логин или пароль";
        }
    } else {
        $message = "Неверный логин или пароль";
    }
}

if (isset($_GET['logout'])) { 
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
        <div>Вы вошли как: <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="?logout">Выйти</a></div>
        
        <h1>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
        <a href="index1.php">Страница 1</a>
        <br><a href="index2.php">Страница 2</a>
        <br><a href="index3.php">Страница 3</a>
        <br><a href="profile.php">Профиль</a>
        <br><a href="users.php">Все пользователи</a>
        <div class="secret-inf">
            <h1>Secret Information:</h1>
            <h4>Secret</h4>
        </div>
    <?php else: ?>

        <?php if (isset($message)): ?>
            <div><?php echo $message; ?></div>
        <?php endif; ?>

        <h2>Регистрация</h2>
        <form method="POST"> 
            <div>
                <input type="text" name="username" placeholder="Имя пользователя" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                <?php if (isset($field_errors['username'])): ?>
                    <div><?php echo $field_errors['username']; ?></div>
                <?php endif; ?>
            </div>
            
            <div>
                <input type="text" name="first_name" placeholder="Имя" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
            </div>
            
            <div>
                <input type="text" name="middle_name" placeholder="Отчество" value="<?php echo isset($_POST['middle_name']) ? htmlspecialchars($_POST['middle_name']) : ''; ?>">
            </div>
            
            <div>
                <input type="text" name="last_name" placeholder="Фамилия" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
            </div>
            
            <div>
                <input type="email" name="email" placeholder="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                <?php if (isset($field_errors['email'])): ?>
                    <div><?php echo $field_errors['email']; ?></div>
                <?php endif; ?>
            </div>
            
            <div>
                <input type="text" name="born_date" placeholder="Дата рождения (дд.мм.гггг)" value="<?php echo isset($_POST['born_date']) ? htmlspecialchars($_POST['born_date']) : ''; ?>">
                <?php if (isset($field_errors['born_date'])): ?>
                    <div><?php echo $field_errors['born_date']; ?></div>
                <?php endif; ?>
            </div>
            
            <div>
                <select name="country">
                    <option value="">Выберите страну</option>
                    <option value="Россия">Россия</option>
                    <option value="Беларусь">Беларусь</option>
                    <option value="Казахстан">Казахстан</option>
                </select>
            </div>
            
            <div>
                <input type="password" name="password" placeholder="Пароль" required>
                <?php if (isset($field_errors['password'])): ?>
                    <div><?php echo $field_errors['password']; ?></div>
                <?php endif; ?>
            </div>
        
            <button type="submit" name="reg">Зарегистрироваться</button>
        </form>

        <h2 id="auth">Авторизация</h2>
        <form method="POST"> 
            <input type="text" name="username" placeholder="Имя пользователя" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit" name="login">Войти</button>
        </form>
        <h1>Secret Information:</h1>
        <h4>**Авторизуйтесь для того чтобы увидеть**</h4>
    <?php endif; ?>
</body>
</html>