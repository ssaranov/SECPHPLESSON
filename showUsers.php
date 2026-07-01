<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <div class="container">
    <title>Список пользователей</title>

</head>
<body>
    <h1>Пользователи</h1>
    <nav class="menu">
        <a href="index.php">Главное</a>        
        <a href="addUser.php">Регистрация</a>        
        <a href="login.php">Вход</a>
        <a href="showUsers.php">Пользователей</a>
    </nav>

    <div class="card">
        <h2>Зарегестрированые пользователи</h2>
    <hr>
    <?php
        $fileName = "users.txt";
        if(!file_exists($fileName))
        {
            echo "<p>Файл users.txt не найден</p>";
        } else {
            $user = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                
            if(count($user) === 0) {
                echo "<p>Пользователей пока нету</p>";
            } else {
                echo "<table border='1'>";
                    echo "<tr>";
                        echo "<th>Логин</th>";
                        echo "<th>Пароль</th>";
                        echo "<th>Email</th>";
                        echo "<th>Имя</th>";
                        echo "<th>Возраст</th>";
                        echo "<th>Город</th>";
                    echo "</tr>";
                    foreach($user as $use) {
                        $parts = explode(":", $use);

                        echo "<tr>";
                            echo "<td>$parts[0]</td>";
                            echo "<td>$parts[1]</td>";
                            echo "<td>$parts[2]</td>";
                            echo "<td>$parts[3]</td>";
                            echo "<td>$parts[4]</td>";
                            echo "<td>$parts[5]</td>";
                        echo "</tr>";
                    }
                echo "</table>";
            }
        }
    ?>
     </div>
     </div>

</body>
</html>