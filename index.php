<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
</head>
<body>
    <h1>Регистрация пользователей</h1>
    <nav class="menu">
        <a href="index.php">Главное</a>        
        <a href="addUser.php">Регистрация</a>        
        <a href="login.php">Вход</a>
        <a href="showUsers.php">Пользователей</a>
        <a href="profile.php">Профиль</a>

    </nav>

    <?php
        $fileName = "users.txt";
        
        $usersCount = 0;

        if(file_exists($fileName))
            {
                $user = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $usersCount = count($user);
            }

            echo "<p class='count'>Количество пользователей: $usersCount</p>"
    ?>
    <p>Исползуйте страницу Регистрации, чтобы добавить нового пользователя.
        После этого перейдите на страницу входа и проверьте логин и пароль.
    </p>
</body>
</html>